#include <Arduino.h>
#include <Servo.h>
#include "config.h"
#include "barrier.h"

static Servo gate;
static unsigned long closeAt = 0;

void barrierInit()  { gate.attach(PIN_SERVO); gate.write(0); }
void barrierOpen()  { gate.write(90); closeAt = millis() + GATE_OPEN_MS; Serial.println("OPENING."); }
bool barrierIsOpen(){ return closeAt != 0; }
void barrierUpdate() {
  if (closeAt && millis() >= closeAt) { gate.write(0); closeAt = 0; }
}