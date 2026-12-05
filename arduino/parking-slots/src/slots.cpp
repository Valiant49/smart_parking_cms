#include <Arduino.h>
#include "config.h"
#include "slots.h"

static bool     occupied[NUM_SLOTS]   = {false};
static uint16_t lastCm[NUM_SLOTS]     = {0};
static uint8_t  streak[NUM_SLOTS]     = {0};   // consecutive reads disagreeing with current state
static uint8_t  current = 0;
static unsigned long lastPing = 0;

void slotsInit() {
  for (uint8_t i = 0; i < NUM_SLOTS; i++) {
    pinMode(PIN_US_TRIG[i], OUTPUT);
    pinMode(PIN_US_ECHO[i], INPUT);
    digitalWrite(PIN_US_TRIG[i], LOW);
  }
}

static uint16_t readCm(uint8_t i) {
  digitalWrite(PIN_US_TRIG[i], LOW);
  delayMicroseconds(2);
  digitalWrite(PIN_US_TRIG[i], HIGH);
  delayMicroseconds(10);
  digitalWrite(PIN_US_TRIG[i], LOW);

  unsigned long us = pulseIn(PIN_US_ECHO[i], HIGH, 12000);  // timeout ~2 m
  if (us == 0) return 999;                                  // no echo
  return us / 58;
}

void slotsUpdate() {
  if (millis() - lastPing < SLOT_PING_MS) return;
  lastPing = millis();

  uint8_t i = current;
  current = (current + 1) % NUM_SLOTS;

  uint16_t cm = readCm(i);
  lastCm[i] = cm;

  bool reading = (cm < SLOT_OCCUPIED_CM);
  if (reading == occupied[i]) {
    streak[i] = 0;                       // agrees with current state
  } else if (++streak[i] >= SLOT_DEBOUNCE_READS) {
    occupied[i] = reading;               // state change confirmed
    streak[i] = 0;
  }
}

bool slotOccupied(uint8_t s)      { return s < NUM_SLOTS && occupied[s]; }
uint16_t slotDistanceCm(uint8_t s){ return s < NUM_SLOTS ? lastCm[s] : 0; }

uint8_t slotsAvailable() {
  uint8_t n = 0;
  for (uint8_t i = 0; i < NUM_SLOTS; i++) if (!occupied[i]) n++;
  return n;
}