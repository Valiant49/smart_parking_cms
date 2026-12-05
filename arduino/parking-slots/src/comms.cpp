#include <Arduino.h>
#include <SoftwareSerial.h>
#include "config.h"
#include "comms.h"

static SoftwareSerial esp(PIN_ESP_RX, PIN_ESP_TX);

void commsInit() { esp.begin(ESP_BAUD); }

// Sends the whole lot state as one line, e.g. "L,100100"  (1 = occupied)
void commsSendSlots(const bool occupied[], uint8_t n) {
  esp.print(F("L,"));
  for (uint8_t i = 0; i < n; i++) esp.print(occupied[i] ? '1' : '0');
  esp.println();

  Serial.print("TX L,");
  for (uint8_t i = 0; i < n; i++) Serial.print(occupied[i] ? '1' : '0');
  Serial.println();
}