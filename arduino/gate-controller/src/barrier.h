#pragma once

void barrierInit();
void barrierOpen(uint8_t gate ); //0 for entrance, 1 for exit
void barrierUpdate();                // call every loop()
bool barrierIsOpen(uint8_t gate);