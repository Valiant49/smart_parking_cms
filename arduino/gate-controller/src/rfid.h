#pragma once

#include <Arduino.h>

void rfidInit();
void rfidUpdate();                              // call every loop()
bool rfidCardScanned(uint8_t gate);             // true ONCE per scan
void rfidUidString(uint8_t gate, char* out);    // e.g. "DEADBEEF" (out >= 21 bytes)
bool rfidUidMatches(uint8_t gate, const uint8_t* uid4);