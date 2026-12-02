#include <Arduino.h>
#include <SPI.h>
#include <MFRC522.h>
#include "config.h"
#include "rfid.h"

static MFRC522 rEntry(PIN_RFID_SS_ENTRY, PIN_RFID_RST_ENTRY);
static MFRC522 rExit(PIN_RFID_SS_EXIT, PIN_RFID_RST_EXIT);
static MFRC522 *readers[2] = {&rEntry, &rExit};

static bool scanned[2] = {false, false};
static uint8_t uidBytes[2][10];
static uint8_t uidLen[2] = {0, 0};

static unsigned long lastCheck = 0;

void rfidInit()
{
    SPI.begin();
    for (uint8_t g = 0; g < 2; g++)
    {
        readers[g]->PCD_Init();
        readers[g]->PCD_SetAntennaGain(readers[g]->RxGain_max);

        // bool ok = readers[g]->PCD_PerformSelfTest();
        // Serial.println(ok ? F("  self-test OK") : F("  self-test FAILED"));
        // readers[g]->PCD_Init();   // must re-init after a self-test

        // Diagnostic: 0x91 or 0x92 = reader OK. 0x00 or 0xFF = wiring problem.
        byte v = readers[g]->PCD_ReadRegister(MFRC522::VersionReg);
        Serial.print(g == GATE_ENTRY ? F("Entry") : F("Exit"));
        Serial.print(F(" reader version: 0x"));
        Serial.println(v, HEX);
    }
}

void rfidUpdate()
{
    // every 2 seconds, make sure each reader is still alive
    if (millis() - lastCheck > 2000)
    {
        lastCheck = millis();
        for (uint8_t g = 0; g < 2; g++)
        {
            byte v = readers[g]->PCD_ReadRegister(MFRC522::VersionReg);
            if (v == 0x00 || v == 0xFF)
                continue;           // not wired / dead, skip
            readers[g]->PCD_Init(); // refresh settings, antenna on
        }
    }

    for (uint8_t g = 0; g < 2; g++)
    {
        MFRC522 *r = readers[g];
        if (!r->PICC_IsNewCardPresent())
            continue;
        if (!r->PICC_ReadCardSerial())
            continue;

        uidLen[g] = r->uid.size;
        for (uint8_t i = 0; i < uidLen[g]; i++)
            uidBytes[g][i] = r->uid.uidByte[i];
        scanned[g] = true;

        r->PICC_HaltA(); // stop the card from being re-read nonstop
        r->PCD_StopCrypto1();
    }
}

bool rfidCardScanned(uint8_t g)
{
    if (scanned[g])
    {
        scanned[g] = false;
        return true;
    }
    return false;
}

void rfidUidString(uint8_t g, char *out)
{
    for (uint8_t i = 0; i < uidLen[g]; i++)
    {
        sprintf(out + i * 2, "%02X", uidBytes[g][i]);
    }
    out[uidLen[g] * 2] = '\0';
}

bool rfidUidMatches(uint8_t g, const uint8_t *uid4)
{
    if (uidLen[g] != 4)
        return false;
    for (uint8_t i = 0; i < 4; i++)
    {
        if (uidBytes[g][i] != uid4[i])
            return false;
    }
    return true;
}
