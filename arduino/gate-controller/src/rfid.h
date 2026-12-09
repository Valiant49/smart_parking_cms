// rfid.h
#pragma once
#include <Arduino.h>

void rfidInit();
void rfidUpdate();
bool rfidCardScanned();                 // true once per scan
void rfidUidString(char* out);          // out >= 21 bytes
bool rfidUidMatches(const uint8_t* uid4);