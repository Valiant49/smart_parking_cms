#pragma once

#include <Arduino.h>

// ---------- Capacity ----------
constexpr uint8_t NUM_SLOTS = 6;
constexpr uint8_t GATE_ENTRY = 0;
constexpr uint8_t GATE_EXIT = 1;

// ---------- RFID (2x RC522, shared SPI: MOSI=11, MISO=12, SCK=13) ----------
constexpr uint8_t PIN_RFID_SS_ENTRY  = 10;
constexpr uint8_t PIN_RFID_RST_ENTRY = 9;
constexpr uint8_t PIN_RFID_SS_EXIT   = 7;
constexpr uint8_t PIN_RFID_RST_EXIT  = 6;


// constexpr uint8_t PIN_RFID_SS_ENTRY  = 7;
// constexpr uint8_t PIN_RFID_RST_ENTRY = 6;
// constexpr uint8_t PIN_RFID_SS_EXIT   = 10;
// constexpr uint8_t PIN_RFID_RST_EXIT  = 9;

// TEMPORARY authorized list (replace later with the CMS database)
constexpr uint8_t AUTH_UIDS[][4] = {
  {0x91, 0x62, 0x05, 0xb1},   // 1
  {0x51, 0x7a, 0x04, 0xb1},   // 2
  {0x61, 0x3f, 0x17, 0xb1},   // 3
  {0xc1, 0xa7, 0x15, 0xb1},   // 4
  {0x81, 0xad, 0xf4, 0xb0},   // 5
  {0x01, 0x60, 0x05, 0xb1},   // 6
  {0x01, 0x21, 0xf4, 0xb0},   // 7
  {0xc1, 0x99, 0x1a, 0xb1},   // 8
  {0x81, 0xca, 0x17, 0xb1},   // 9
};

constexpr uint8_t AUTH_UID_COUNT = sizeof(AUTH_UIDS) / sizeof(AUTH_UIDS[0]);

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