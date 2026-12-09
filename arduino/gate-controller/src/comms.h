#pragma once

#include <Arduino.h>

void commsInit();
void commsSendScan(const char* uid);
bool commsPollReply(char& verdict);     // only replies addressed to GATE_ID