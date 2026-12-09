#include <Arduino.h>
#include "config.h"
#include "vehicle_sensor.h"

void vehicleSensorInit() { pinMode(PIN_IR, INPUT_PULLUP); }
bool vehicleAtGate()     { return digitalRead(PIN_IR) == LOW; }