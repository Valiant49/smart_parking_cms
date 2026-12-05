#pragma once
#include <Arduino.h>
void commsInit();
void commsSendSlots(const bool occupied[], uint8_t n);