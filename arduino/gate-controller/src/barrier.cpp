#include <Arduino.h>
#include <Servo.h>
#include "config.h"
#include "barrier.h"

static Servo gates[2];
static unsigned long closeAt[2] = {0,0};

void barrierInit() {
    gates[GATE_ENTRY].attach(PIN_SERVO_ENTRY);
    gates[GATE_EXIT].attach(PIN_SERVO_EXIT);
    gates[GATE_ENTRY].write(0);    
    gates[GATE_EXIT].write(0);
}

void barrierOpen(uint8_t g) {
    gates[g].write(90);
    closeAt[g] = millis() + GATE_OPEN_MS;
}

void barrierUpdate() {
    for (uint8_t g = 0; g < 2; g++)
    {
        if (closeAt[g] && millis() >= closeAt[g])
        {
            gates[g].write(0);
            closeAt[g] = 0;
        }
    }
}

bool barrierIsOpen(uint8_t g) { return closeAt[g] != 0; }