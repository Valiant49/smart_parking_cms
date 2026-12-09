// rfid.cpp
#include <Arduino.h>
#include <SPI.h>
#include <MFRC522.h>
#include "config.h"
#include "rfid.h"

static MFRC522 reader(PIN_RFID_SS, PIN_RFID_RST);
static bool scanned = false;
static uint8_t uidBytes[10];
static uint8_t uidLen = 0;
static unsigned long lastCheck = 0;

static bool versionOk(byte v) { return v == 0x91 || v == 0x92; }

static void configReader() {
  reader.PCD_Init();                       // default gain; add max gain only if range is poor
}

void rfidInit() {
  pinMode(PIN_RFID_SS, OUTPUT);
  digitalWrite(PIN_RFID_SS, HIGH);
  SPI.begin();
  configReader();
  byte v = reader.PCD_ReadRegister(MFRC522::VersionReg);
  Serial.print(F("RFID version: 0x")); Serial.println(v, HEX);
}

void rfidUpdate() {
  if (millis() - lastCheck > 2000) {       // only touch the reader if unhealthy
    lastCheck = millis();
    byte v  = reader.PCD_ReadRegister(MFRC522::VersionReg);
    byte tx = reader.PCD_ReadRegister(MFRC522::TxControlReg);
    if (!versionOk(v) || (tx & 0x03) != 0x03) configReader();
  }

  if (!reader.PICC_IsNewCardPresent()) return;
  if (!reader.PICC_ReadCardSerial())   return;

  uidLen = reader.uid.size;
  for (uint8_t i = 0; i < uidLen; i++) uidBytes[i] = reader.uid.uidByte[i];
  scanned = true;

  //DEBUG
  Serial.print(F("[RFID] card read, len="));
  Serial.println(uidLen);

  reader.PICC_HaltA();
  reader.PCD_StopCrypto1();
}

bool rfidCardScanned() {
  if (scanned) { scanned = false; return true; }
  return false;
}

void rfidUidString(char* out) {
  for (uint8_t i = 0; i < uidLen; i++) sprintf(out + i * 2, "%02X", uidBytes[i]);
  out[uidLen * 2] = '\0';
}

bool rfidUidMatches(const uint8_t* uid4) {
  if (uidLen != 4) return false;
  for (uint8_t i = 0; i < 4; i++) if (uidBytes[i] != uid4[i]) return false;
  return true;
}