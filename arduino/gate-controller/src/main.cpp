#include <Arduino.h>
#include "config.h"

// put function declarations here:
#include "barrier.h"
#include "vehicle_sensor.h"
#include "display.h"
#include "buzzer.h"
#include "rfid.h"
#include "comms.h"

bool isAuthorized(uint8_t gate);

static bool wasEntryOpen = false;

static bool          pending[2]  = {false, false};
static unsigned long askedAt[2]  = {0, 0};

static void grantAccess(uint8_t gate) {
  barrierOpen(gate);
  displayText("Welcome", "Access OK");
  buzzerVehicleDetected();
}

static void denyAccess(uint8_t gate) {
  displayText("Access", "DENIED");
  buzzerAccessDenied();
}

static void handleScan(uint8_t gate) {
  if (pending[gate]) return;                       // already waiting on the server
  if (barrierIsOpen(gate)) {
    displayText("Gate busy", "Please wait");
    return;
  }
  char uid[21];
  rfidUidString(gate, uid);
  commsSendScan(gate, uid);
  askedAt[gate] = millis();
  pending[gate] = true;
  displayText("Checking...", "");
}

static void handleReplies() {
  uint8_t g; char v;
  while (commsPollReply(g, v)) {
    if (!pending[g]) continue;
    pending[g] = false;
    if (v == 'A')      grantAccess(g);
    else if (v == 'D') denyAccess(g);
    else               isAuthorized(g) ? grantAccess(g) : denyAccess(g);  // 'F'
  }
  // timeout fallback: the ESP32 never answered
  for (uint8_t i = 0; i < 2; i++) {
    if (pending[i] && millis() - askedAt[i] > AUTH_TIMEOUT_MS) {
      pending[i] = false;
      isAuthorized(i) ? grantAccess(i) : denyAccess(i);
    }
  }
}

void setup()
{
  // put your setup code here, to run once:
  Serial.begin(9600);
  barrierInit();
  vehicleSensorInit();
  I2CLCDInit();
  buzzerInit();
  displayText("Welcome!", "");
  rfidInit();
  commsInit();
}

void loop()
{
  // put your main code here, to run repeatedly:
  barrierUpdate();
  rfidUpdate();

  static bool wasAtEntry = false;
  static bool wasAtExit = false;
  bool entryOpen = barrierIsOpen(GATE_ENTRY);
  // bool exitOpen = barrierIsOpen(GATE_EXIT);
  // 1. Card scans go to the ESP32 / CMS
  if (rfidCardScanned(GATE_ENTRY)) handleScan(GATE_ENTRY);
  if (rfidCardScanned(GATE_EXIT))  handleScan(GATE_EXIT);

  // 2. Verdicts coming back (plus timeout feedback)
  handleReplies();

  // 3. IR prompts and the gate-closed message (unchanged)
  bool atEntry = vehicleAtGate(GATE_ENTRY);
  bool atExit  = vehicleAtGate(GATE_EXIT);

  if (atEntry && !wasAtEntry) displayText("Please tap", "your card.");
  if (atExit  && !wasAtExit)  displayText("Please tap", "your card.");

  if (wasEntryOpen && !entryOpen) displayText("Gate closed.", "Welcome!");

  wasAtEntry   = atEntry;
  wasAtExit    = atExit;
  wasEntryOpen = entryOpen;

  delay(50);
}

// put function definitions here:
bool isAuthorized(uint8_t gate)
{
  for (uint8_t i = 0; i < AUTH_UID_COUNT; i++)
  {
    if (rfidUidMatches(gate, AUTH_UIDS[i]))
      return true;
  }
  return false;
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