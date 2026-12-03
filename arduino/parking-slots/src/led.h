#pragma once
#include <Arduino.h>
#include "config.h"

void ledsInit();
void ledsShow(const bool occupied[NUM_SLOTS]);