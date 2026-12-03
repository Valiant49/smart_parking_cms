#pragma once
#include <Arduino.h>
#include "config.h"

void slotsInit();
void slotsUpdate();                  // call every loop()
bool slotOccupied(uint8_t slot);
uint8_t slotsAvailable();
uint16_t slotDistanceCm(uint8_t slot);   // for calibration