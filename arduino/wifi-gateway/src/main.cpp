#include <Arduino.h>
#include <WiFi.h>
#include <HTTPClient.h>

const char* WIFI_SSID = "CABLELINK-E750";
const char* WIFI_PASS = "24418A001002";
const char* SCAN_URL  = "http://192.168.0.4/parking/api/scan.php";  // your PC's LAN IP
const char* API_KEY   = "change-me";                                  // must match scan.php

const char* SLOTS_URL = "http://192.168.0.4/parking/api/slots.php";

static void reply(char verdict, int gate) {
  Serial1.print(verdict);
  Serial1.println(gate);
  Serial.printf("-> %c%d\n", verdict, gate);
}

static bool validUid(const String& u) {
  if (u.length() < 8 || u.length() > 20) return false;
  for (size_t i = 0; i < u.length(); i++) if (!isxdigit(u[i])) return false;
  return true;
}

void setup() {
  Serial.begin(115200);
  Serial1.begin(9600, SERIAL_8N1, 16, 17);   // RX=16, TX=17
  Serial1.setTimeout(200);
  Serial2.begin(9600, SERIAL_8N1, 4, -1);   // RX = GPIO4, no TX (slot Uno is send-only)
  Serial2.setTimeout(200);
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  Serial.println("Connecting to Wi-Fi...");
}

void loop() {
  // static unsigned long lastBeat = 0;
  // if (millis() - lastBeat > 2000) {
  //   lastBeat = millis();
  //   Serial.printf("alive, wifi status=%d\n", WiFi.status());
  // }

  // reconnect in the background, never block
  static unsigned long lastTry = 0;
  static bool wasUp = false;
  bool up = (WiFi.status() == WL_CONNECTED);
  if (up && !wasUp) { Serial.print("Wi-Fi OK, IP: "); Serial.println(WiFi.localIP()); }
  wasUp = up;
  if (!up && millis() - lastTry > 5000) { lastTry = millis(); WiFi.reconnect(); }

 if (Serial2.available()) {
    String s = Serial2.readStringUntil('\n');
    int sp = s.indexOf("L,");
    if (sp >= 0) {
      s = s.substring(sp + 2);
      s.trim();
      bool ok = s.length() >= 1 && s.length() <= 12;
      for (size_t i = 0; i < s.length() && ok; i++) if (s[i] != '0' && s[i] != '1') ok = false;

      if (ok && up) {
        HTTPClient h2;
        h2.setConnectTimeout(700);
        h2.setTimeout(700);
        h2.begin(SLOTS_URL);
        h2.addHeader("Content-Type", "application/x-www-form-urlencoded");
        int c = h2.POST("key=" + String(API_KEY) + "&state=" + s);
        Serial.printf("slots %s -> HTTP %d\n", s.c_str(), c);
        h2.end();
      }
    }
  }


  if (!Serial1.available()) return;
  String line = Serial1.readStringUntil('\n');
  int p = line.indexOf("S,");                // skip any junk before the real message
  if (p < 0) return;
  line = line.substring(p);
  line.trim();

  int c2 = line.indexOf(',', 2);
  if (c2 < 0) return;
  int gate = line.substring(2, c2).toInt();
  String uid = line.substring(c2 + 1);
  uid.toUpperCase();
  if ((gate != 0 && gate != 1) || !validUid(uid)) { Serial.println("bad line, dropped"); return; }

  Serial.printf("scan gate=%d uid=%s\n", gate, uid.c_str());
  if (!up) { reply('F', gate); return; }     // tell the Uno to use its local array

  HTTPClient http;
  http.setConnectTimeout(700);
  http.setTimeout(700);                      // total stays under the Uno's 1500 ms
  http.begin(SCAN_URL);
  http.addHeader("Content-Type", "application/x-www-form-urlencoded");
  int code = http.POST("key=" + String(API_KEY) + "&gate=" + gate + "&uid=" + uid);

  if (code == 200) {
    String body = http.getString();
    reply(body.indexOf("\"allowed\":true") >= 0 ? 'A' : 'D', gate);
  } else {
    Serial.printf("HTTP error: %d\n", code);
    reply('F', gate);
  }
  http.end();
}