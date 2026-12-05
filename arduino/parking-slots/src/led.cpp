#include <Arduino.h>
#include "config.h"
#include "led.h"

static uint8_t lastGreen = 0, lastRed = 0;
static bool    firstShow = true;

static void shiftOutBoth(uint8_t red, uint8_t green) {
  digitalWrite(PIN_SR_LATCH, LOW);
  shiftOut(PIN_SR_DATA, PIN_SR_CLOCK, MSBFIRST, red);     // ends up in chip 2
  shiftOut(PIN_SR_DATA, PIN_SR_CLOCK, MSBFIRST, green);   // stays in chip 1
  digitalWrite(PIN_SR_LATCH, HIGH);
}

void ledsInit() {
  pinMode(PIN_SR_DATA, OUTPUT);
  pinMode(PIN_SR_CLOCK, OUTPUT);
  pinMode(PIN_SR_LATCH, OUTPUT);
  shiftOutBoth(0, 0);                 // all off at startup
}

void ledsShow(const bool occupied[NUM_SLOTS]) {
  uint8_t green = 0, red = 0;
  for (uint8_t i = 0; i < NUM_SLOTS; i++) {
    if (occupied[i]) red   |= (1 << i);
    else             green |= (1 << i);
  }
  if (!firstShow && green == lastGreen && red == lastRed) return;  // nothing changed
  firstShow = false;
  lastGreen = green;
  lastRed   = red;
  shiftOutBoth(red, green);
}