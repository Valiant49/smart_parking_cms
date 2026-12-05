#pragma once

constexpr uint8_t NUM_SLOTS = 5;

constexpr uint8_t PIN_US_TRIG[] = {2, 4, 6, 8, 10, 12};
constexpr uint8_t PIN_US_ECHO[] = {3, 5, 7, 9, 11, 13};

constexpr uint8_t PIN_SR_DATA  = A0;
constexpr uint8_t PIN_SR_CLOCK = A1;
constexpr uint8_t PIN_SR_LATCH = A2;

constexpr uint8_t  SLOT_OCCUPIED_CM    = 10;   // closer than this = car present
constexpr uint8_t  SLOT_DEBOUNCE_READS = 3;    // same result N times before changing state
constexpr unsigned long SLOT_PING_MS   = 60;   // gap between pings (one sensor at a time)

constexpr uint8_t PIN_ESP_RX = A4;   // unused, required by SoftwareSerial
constexpr uint8_t PIN_ESP_TX = A3;
constexpr unsigned long ESP_BAUD = 9600;
constexpr unsigned long SLOT_HEARTBEAT_MS = 30000;