#include <Arduino.h>
#include "config.h"
#include "barrier.h"
#include "vehicle_sensor.h"
#include "buzzer.h"
#include "rfid.h"
#include "comms.h"
#if HAS_LCD
#include "display.h"
#endif

static void show(const char* a, const char* b) {
#if HAS_LCD
  displayText(a, b);
#endif
}

static bool pending = false;
static unsigned long askedAt = 0;

static bool isAuthorized() {
  for (uint8_t i = 0; i < AUTH_UID_COUNT; i++)
    if (rfidUidMatches(AUTH_UIDS[i])) return true;
  return false;
}

static void grant() { barrierOpen(); show("Welcome", "Access OK"); buzzerVehicleDetected(); }
static void deny()  { show("Access", "DENIED"); buzzerAccessDenied(); }

static void handleScan() {
  if (pending) return;
  if (barrierIsOpen()) { show("Gate busy", "Please wait"); return; }
  char uid[21];
  rfidUidString(uid);
  commsSendScan(uid);
  askedAt = millis();
  pending = true;
  show("Checking...", "");
}

static void handleReplies() {
  char v;
  while (commsPollReply(v)) {
    if (!pending) continue;
    pending = false;
    if (v == 'A') grant();
    else if (v == 'D') deny();
    else isAuthorized() ? grant() : deny();          // 'F'
  }
  if (pending && millis() - askedAt > AUTH_TIMEOUT_MS) {
    pending = false;
    isAuthorized() ? grant() : deny();
  }
}

void setup() {
  Serial.begin(9600);
  barrierInit();
  vehicleSensorInit();
  buzzerInit();
#if HAS_LCD
  I2CLCDInit();
#endif
  show("Welcome!", "");
  rfidInit();
  commsInit();
}

void loop() {
  static bool wasAt = false, wasOpen = false;

  barrierUpdate();
  rfidUpdate();
  if (rfidCardScanned()) handleScan();
  handleReplies();

  bool at = vehicleAtGate();
  bool open = barrierIsOpen();
  if (at && !wasAt) show("Please tap", "your card.");
  if (wasOpen && !open) show("Gate closed.", "Welcome!");
  wasAt = at; wasOpen = open;

  delay(20);
}
// ---------------------------------------
// Test Sketch

// #include <Arduino.h>
// #include <SoftwareSerial.h>

// SoftwareSerial esp(A0, A1);   // RX, TX

// void setup() 
// { 
//   Serial.begin(9600);
//   esp.begin(9600); 
// }

// void loop() {
//   esp.println("S,0,TEST1234");
//   delay(1000);
//   while (esp.available()) Serial.write(esp.read());
// }