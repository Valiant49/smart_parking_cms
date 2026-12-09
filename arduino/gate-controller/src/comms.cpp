#include <Arduino.h>
#include <SoftwareSerial.h>
#include "config.h"
#include "comms.h"

static SoftwareSerial esp(PIN_ESP_RX, PIN_ESP_TX);
static char line[8];
static uint8_t len = 0;

void commsInit() { esp.begin(ESP_BAUD); }

void commsSendScan(const char* uid) {
  esp.print(F("S,")); esp.print(GATE_ID); esp.print(','); esp.println(uid);
}

bool commsPollReply(char& verdict) {
  while (esp.available()) {
    char c = esp.read();
    if (c == '\r') continue;
    if (c != '\n') { if (len < sizeof(line) - 1) line[len++] = c; continue; }
    bool ok = (len == 2) && (line[0]=='A' || line[0]=='D' || line[0]=='F')
              && (line[1] == '0' + GATE_ID);
    if (ok) verdict = line[0];
    len = 0;
    if (ok) return true;
  }
  return false;
}