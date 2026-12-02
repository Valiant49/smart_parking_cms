#include <Arduino.h>
#include "config.h"

// put function declarations here:
#include "barrier.h"
#include "vehicle_sensor.h"
#include "display.h"
#include "buzzer.h"
#include "rfid.h"

bool isAuthorized(uint8_t gate);

static bool wasEntryOpen = false;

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
}

void loop()
{
  // put your main code here, to run repeatedly:
  barrierUpdate();
  rfidUpdate();

  static bool wasAtEntry = false;
  static bool wasAtExit = false;
  bool entryOpen = barrierIsOpen(GATE_ENTRY);

  // in loop(), after rfidUpdate():
  if (rfidCardScanned(GATE_ENTRY))
  {
    if (entryOpen)
    {
      displayText("Gate busy", "Please wait");
    }
    else if (isAuthorized(GATE_ENTRY))
    {
      barrierOpen(GATE_ENTRY);
      displayText("Welcome", "Access OK");
      buzzerVehicleDetected();
    }
    else
    {
      displayText("Access", "DENIED");
      buzzerAccessDenied(); // replaces your serial 'd' placeholder
    }
  }

  if (rfidCardScanned(GATE_EXIT))
  {
    if (entryOpen)
    {
      displayText("Gate busy", "Please wait");
    }
    else if (isAuthorized(GATE_EXIT))
    {
      barrierOpen(GATE_EXIT);
      displayText("Welcome", "Access OK");
      buzzerVehicleDetected();
    }
    else
    {
      displayText("Access", "DENIED");
      buzzerAccessDenied(); // replaces your serial 'd' placeholder
    }
  }

  bool atEntry = vehicleAtGate(GATE_ENTRY);
  bool atExit = vehicleAtGate(GATE_EXIT);

  if (atEntry && !wasAtEntry)
  {
    // barrierOpen(GATE_ENTRY);
    displayText("Please tap", "your card.");
    // buzzerVehicleDetected();
  }

  if (wasEntryOpen && !entryOpen)
  { // was open, now closed
    displayText("Gate closed.", "Welcome!");
  }

  if (atExit && !wasAtExit)
  {
    // barrierOpen(GATE_EXIT);
    displayText("Please tap", "your card.");
    // buzzerVehicleDetected();
  }

  wasAtEntry = atEntry;
  wasAtExit = atExit;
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