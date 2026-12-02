#include <Arduino.h>
#include "config.h"


// put function declarations here:
#include "barrier.h"
#include "vehicle_sensor.h"
#include "display.h"
#include "buzzer.h"

static bool wasEntryOpen = false;

void setup() {
  // put your setup code here, to run once:
  Serial.begin(9600);
  barrierInit();  
  vehicleSensorInit();
  I2CLCDInit();
  buzzerInit();
  displayText("Welcome!", "");
}

void loop() {
  // put your main code here, to run repeatedly:
  barrierUpdate();

  static bool wasAtEntry = false;
  static bool wasAtExit = false;
  bool entryOpen = barrierIsOpen(GATE_ENTRY);

  bool atEntry = vehicleAtGate(GATE_ENTRY);
  bool atExit = vehicleAtGate(GATE_EXIT);

  if (atEntry && !wasAtEntry){
    barrierOpen(GATE_ENTRY);
    displayText("Welcome!", "Entering.");
    buzzerVehicleDetected();
  }
  
  if (wasEntryOpen && !entryOpen) {          // was open, now closed
    displayText("Gate closed.", "Welcome!");
    
  }

  if (atExit && !wasAtExit){
    barrierOpen(GATE_EXIT);
    buzzerVehicleDetected();
  }

  if (Serial.available() && Serial.read() == 'd') {
    displayText("Access", "DENIED");
    buzzerAccessDenied();
  }

  wasAtEntry = atEntry;
  wasAtExit = atExit;
  wasEntryOpen = entryOpen;

  delay(50);
}

// // put function definitions here:
// #include <Arduino.h>
// #include <Servo.h>
// #include "config.h"

// Servo s;

// void setup() {
//   Serial.begin(9600);
//   s.attach(PIN_SERVO_ENTRY);   // pin 4
// }

// void loop() {
//   Serial.println("to 0");
//   s.write(0);
//   delay(2000);
//   Serial.println("to 90");
//   s.write(90);
//   delay(2000);
// }