#include <Arduino.h>
#include "config.h"
#include "led.h"
#include "slots.h"

void setup() {
  Serial.begin(9600);
  slotsInit();
  ledsInit();
}

void loop() {
  slotsUpdate();

  bool occ[NUM_SLOTS];
  for (uint8_t i = 0; i < NUM_SLOTS; i++) occ[i] = slotOccupied(i);
  ledsShow(occ);

  static unsigned long lastPrint = 0;
  if (millis() - lastPrint > 500) {
    lastPrint = millis();
    for (uint8_t i = 0; i < NUM_SLOTS; i++) {
      Serial.print("S"); Serial.print(i + 1);
      Serial.print(": "); Serial.print(slotDistanceCm(i));
      Serial.print("cm ");
      Serial.print(slotOccupied(i) ? "OCC  " : "free ");
    }
    Serial.println();
  }
}