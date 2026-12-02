#pragma once

#include <Arduino.h>

// ---------- Capacity ----------
constexpr uint8_t NUM_SLOTS = 6;
constexpr uint8_t GATE_ENTRY = 0;
constexpr uint8_t GATE_EXIT = 1;

// ---------- RFID (RC522 x2, shared SPI) ----------
// Mega SPI: MOSI=51, MISO=50, SCK=52 (fixed by hardware, don't reassign)
constexpr uint8_t PIN_RFID_SS_ENTRY  = 53;
constexpr uint8_t PIN_RFID_RST_ENTRY = 5;
constexpr uint8_t PIN_RFID_SS_EXIT   = 49;
constexpr uint8_t PIN_RFID_RST_EXIT  = 6;

// ---------- Servos (barriers) ----------
constexpr uint8_t PIN_SERVO_ENTRY = 4;
constexpr uint8_t PIN_SERVO_EXIT  = 5;
constexpr uint8_t SERVO_CLOSED_DEG = 0;
constexpr uint8_t SERVO_OPEN_DEG   = 90;
constexpr unsigned long GATE_OPEN_MS = 5000;   // auto-close timeout

// ---------- IR sensors (vehicle detection at gates) ----------
constexpr uint8_t PIN_IR_ENTRY = 2;
constexpr uint8_t PIN_IR_EXIT  = 3;
constexpr bool    IR_ACTIVE_LOW = true;        // most IR modules output LOW on detect

// ---------- Ultrasonic sensors (one per slot) ----------
// constexpr uint8_t PIN_US_TRIG[NUM_SLOTS] = {24, 26, 28, 30, 32, 34};
// constexpr uint8_t PIN_US_ECHO[NUM_SLOTS] = {25, 27, 29, 31, 33, 35};
// constexpr uint16_t SLOT_OCCUPIED_CM   = 10;    // closer than this = occupied
// constexpr uint8_t  SLOT_DEBOUNCE_READS = 3;    // consecutive reads to change state
// constexpr unsigned long SLOT_POLL_MS   = 200;

// ---------- LED indicators (one per slot, or red/green pairs) ----------
// constexpr uint8_t PIN_LED_GREEN[NUM_SLOTS] = {36, 38, 40, 42, 44, 46};
// constexpr uint8_t PIN_LED_RED[NUM_SLOTS]   = {37, 39, 41, 43, 45, 47};

// ---------- Buzzer ----------
constexpr uint8_t PIN_BUZZER = 8;
constexpr uint16_t TONE_DETECT_HZ = 2000;   // high
constexpr uint16_t TONE_DENIED_HZ = 400;    // low
constexpr uint16_t BEEP_DETECT_MS = 150;
constexpr uint16_t BEEP_DENIED_MS = 500;

// ---------- LCD I2C ----------
// Mega I2C: SDA=20, SCL=21 (fixed)
constexpr uint8_t LCD_ADDR = 0x27;             // some modules use 0x3F
constexpr uint8_t LCD_COLS = 16;
constexpr uint8_t LCD_ROWS = 2;

// ---------- ESP8266/ESP32 link ----------
// Serial1 on Mega: TX1=18, RX1=19 (fixed)
#define ESP_SERIAL Serial1
constexpr unsigned long ESP_BAUD = 115200;

// ---------- Debug ----------
constexpr unsigned long DEBUG_BAUD = 115200;