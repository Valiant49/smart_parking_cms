#include <Arduino.h>
#include "config.h"
#include "led.h"
#include "slots.h"
#include "comms.h"

void setup() {
  Serial.begin(9600);
  slotsInit();
  ledsInit();
  commsInit();
}

void loop() {
  slotsUpdate();

  bool occ[NUM_SLOTS];
  static bool prev[NUM_SLOTS];
  static unsigned long lastSent = 0;
  static bool first = true;
  for (uint8_t i = 0; i < NUM_SLOTS; i++) occ[i] = slotOccupied(i);
  ledsShow(occ);

  // static unsigned long lastPrint = 0;
  // if (millis() - lastPrint > 500) {
  //   lastPrint = millis();
  //   for (uint8_t i = 0; i < NUM_SLOTS; i++) {
  //     Serial.print("S"); Serial.print(i + 1);
  //     Serial.print(": "); Serial.print(slotDistanceCm(i));
  //     Serial.print("cm ");
  //     Serial.print(slotOccupied(i) ? "OCC  " : "free ");
  //   }
  //   Serial.println();
  // }

  bool changed = first;
  for (uint8_t i = 0; i < NUM_SLOTS; i++) if (occ[i] != prev[i]) changed = true;

  if (changed || millis() - lastSent > SLOT_HEARTBEAT_MS) {
    commsSendSlots(occ, NUM_SLOTS);
    lastSent = millis();
    first = false;
    for (uint8_t i = 0; i < NUM_SLOTS; i++) prev[i] = occ[i];
  }


}