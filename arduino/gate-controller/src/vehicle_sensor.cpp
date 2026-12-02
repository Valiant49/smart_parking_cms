// vehicle_sensor.cpp
#include <Arduino.h>
#include "config.h"
#include "vehicle_sensor.h"

void vehicleSensorInit() {
  pinMode(PIN_IR_ENTRY, INPUT_PULLUP);
  pinMode(PIN_IR_EXIT, INPUT_PULLUP);
}

bool vehicleAtGate(uint8_t gate) {
  if (gate == GATE_ENTRY) return digitalRead(PIN_IR_ENTRY) == LOW;
  if (gate == GATE_EXIT)  return digitalRead(PIN_IR_EXIT)  == LOW;
  return false;
}