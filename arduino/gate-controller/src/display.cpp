#include <Arduino.h>
#include <LiquidCrystal_I2C.h>
#include "config.h"
#include "display.h"

LiquidCrystal_I2C lcd = LiquidCrystal_I2C(LCD_ADDR, LCD_COLS, 2);

static String lastLine1 = "";
static String lastLine2 = "";

void I2CLCDInit() {
    byte error, address;
    int nDevices;
    Serial.println("Scanning I2C Bus...");
    nDevices = 0;
    for (address = 1; address < 127; address++ ) {
        Wire.beginTransmission(address);
        error = Wire.endTransmission();
        if (error == 0) {
            Serial.print("I2C device found at address 0x0");
            Serial.print(address, HEX);
            Serial.println(" ");
            nDevices++;
        }
    }
    if (nDevices == 0)
        Serial.println("No I2C devices found\n");
    else
        Serial.println("Scan Complete\n");
    delay(1000);

    lcd.init();
    lcd.backlight();
    lcd.print("Booting...");
    delay(500);
    lcd.clear();
}

void displayText(String line1, String line2) {
    if (line1 == lastLine1 && line2 == lastLine2) return;

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(line1);
    lcd.setCursor(0, 1);
    lcd.print(line2);

    lastLine1 = line1;
    lastLine2 = line2;
}
