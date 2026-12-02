#include <Arduino.h>
#include "config.h"
#include "buzzer.h"

void buzzerInit() {
  pinMode(PIN_BUZZER, OUTPUT);
}

void buzzerVehicleDetected() {
  tone(PIN_BUZZER, TONE_DETECT_HZ, BEEP_DETECT_MS);
}

void buzzerAccessDenied() {
  tone(PIN_BUZZER, TONE_DENIED_HZ, BEEP_DENIED_MS);
}