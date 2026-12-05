#pragma once
#include <Arduino.h>

void commsInit();
void commsSendScan(uint8_t gate, const char* uid);
// true once when a full reply line arrives. verdict: 'A', 'D' or 'F'
bool commsPollReply(uint8_t &gate, char &verdict);