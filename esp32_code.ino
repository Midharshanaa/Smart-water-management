#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include <OneWire.h>
#include <DallasTemperature.h>

/* -------- WiFi Credentials -------- */
const char* ssid = "rahul";
const char* password = "11111111";

/* -------- Existing PHP Server -------- */
String serverName = "https://electrorefurb.in/water/insert.php";

/* -------- Supabase -------- */
const char* supabaseUrl =
"https://karvdhzgqtwerrrxkhjs.supabase.co/rest/v1/water_monitoring";

const char* supabaseKey =
"eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImthcnZkaHpncXR3ZXJycnhraGpzIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzkxMDc4OTMsImV4cCI6MjA5NDY4Mzg5M30.Ych69KHMyRNdUQ7QG9MzI-clmW2OuVrSOrfh_k-FUH0";

/* -------- Pin Definitions -------- */
#define ONE_WIRE_BUS 4
#define TURBIDITY_PIN 34
#define TDS_PIN       35
#define LEVEL_PIN     32

#define FLOW1_PIN 27
#define FLOW2_PIN 14

/* -------- Serial to Arduino -------- */
HardwareSerial linkSerial(2);   // TX=17 RX=16

/* -------- Temperature Sensor -------- */
OneWire oneWire(ONE_WIRE_BUS);
DallasTemperature sensors(&oneWire);

/* -------- Flow Variables -------- */
volatile int pulseCount1 = 0;
volatile int pulseCount2 = 0;

float flowRate1 = 0;
float flowRate2 = 0;

unsigned long lastFlowCheck = 0;

/* -------- Leak Detection Variables -------- */
unsigned long lastFlowTime1 = 0;
unsigned long lastFlowTime2 = 0;

bool leak1 = false;
bool leak2 = false;

const unsigned long LEAK_TIMEOUT = 15000;

/* -------- Interrupt Functions -------- */
void IRAM_ATTR flow1Pulse() {
  pulseCount1++;
}

void IRAM_ATTR flow2Pulse() {
  pulseCount2++;
}

/* -------- Setup -------- */
void setup()
{
  Serial.begin(115200);

  linkSerial.begin(9600, SERIAL_8N1, 16, 17);

  sensors.begin();

  pinMode(FLOW1_PIN, INPUT_PULLUP);
  pinMode(FLOW2_PIN, INPUT_PULLUP);

  attachInterrupt(digitalPinToInterrupt(FLOW1_PIN), flow1Pulse, FALLING);
  attachInterrupt(digitalPinToInterrupt(FLOW2_PIN), flow2Pulse, FALLING);

  Serial.println("ESP32 Water Monitoring System");

  /* ---- WiFi ---- */
  WiFi.begin(ssid, password);

  Serial.print("Connecting to WiFi");

  while (WiFi.status() != WL_CONNECTED)
  {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi Connected");
}

/* -------- Main Loop -------- */
void loop()
{
  /* ---- Temperature ---- */
  sensors.requestTemperatures();
  float temperature = sensors.getTempCByIndex(0);

  /* ---- Analog Sensors ---- */
  int turbidityValue = analogRead(TURBIDITY_PIN);
  int tdsValue       = analogRead(TDS_PIN);
  int levelValue     = analogRead(LEVEL_PIN);

  /* ---- Flow Calculation ---- */
  if (millis() - lastFlowCheck >= 1000)
  {
    detachInterrupt(digitalPinToInterrupt(FLOW1_PIN));
    detachInterrupt(digitalPinToInterrupt(FLOW2_PIN));

    flowRate1 = pulseCount1 / 7.5;
    flowRate2 = pulseCount2 / 7.5;

    if (flowRate1 > 0) lastFlowTime1 = millis();
    if (flowRate2 > 0) lastFlowTime2 = millis();

    pulseCount1 = 0;
    pulseCount2 = 0;

    lastFlowCheck = millis();

    attachInterrupt(digitalPinToInterrupt(FLOW1_PIN), flow1Pulse, FALLING);
    attachInterrupt(digitalPinToInterrupt(FLOW2_PIN), flow2Pulse, FALLING);
  }

  /* ---- Leak Detection ---- */
  leak1 = (millis() - lastFlowTime1 > LEAK_TIMEOUT);
  leak2 = (millis() - lastFlowTime2 > LEAK_TIMEOUT);

  String leak1Status = leak1 ? "YES" : "NO";
  String leak2Status = leak2 ? "YES" : "NO";

  /* ---- Serial Debug ---- */
  Serial.println("Uploading Data...");

  Serial.print("Temperature: ");
  Serial.println(temperature);

  Serial.print("Turbidity: ");
  Serial.println(turbidityValue);

  Serial.print("TDS: ");
  Serial.println(tdsValue);

  Serial.print("Water Level: ");
  Serial.println(levelValue);

  Serial.print("Flow1: ");
  Serial.println(flowRate1);

  Serial.print("Flow2: ");
  Serial.println(flowRate2);

  Serial.print("Leak1: ");
  Serial.println(leak1Status);

  Serial.print("Leak2: ");
  Serial.println(leak2Status);

  /* ---- Send Data to Arduino GSM ---- */
  String serialData =
    String(temperature) + "," +
    String(turbidityValue) + "," +
    String(tdsValue) + "," +
    String(levelValue) + "," +
    String(leak1) + "," +
    String(leak2);

  linkSerial.println(serialData);

  /* ===================================================== */
  /* -------- Upload to Existing PHP + MySQL -------- */
  /* ===================================================== */

  if (WiFi.status() == WL_CONNECTED)
  {
    WiFiClientSecure client;
    client.setInsecure();

    HTTPClient https;

    String fullURL = serverName +
      "?temperature=" + String(temperature) +
      "&turbidity=" + String(turbidityValue) +
      "&tds=" + String(tdsValue) +
      "&water_level=" + String(levelValue) +
      "&flow1=" + String(flowRate1) +
      "&flow2=" + String(flowRate2) +
      "&leak1=" + leak1Status +
      "&leak2=" + leak2Status;

    https.begin(client, fullURL);

    int code = https.GET();

    Serial.print("PHP Server Response: ");
    Serial.println(code);

    https.end();
  }

  delay(1000);

  /* ===================================================== */
  /* -------- Upload to Supabase -------- */
  /* ===================================================== */

  if (WiFi.status() == WL_CONNECTED)
  {
    WiFiClientSecure client2;
    client2.setInsecure();

    HTTPClient https2;

    https2.begin(client2, supabaseUrl);

    https2.addHeader("Content-Type", "application/json");
    https2.addHeader("apikey", supabaseKey);
    https2.addHeader("Authorization",
                     String("Bearer ") + supabaseKey);

    String jsonData = "{";

    jsonData += "\"temperature\":" + String(temperature) + ",";
    jsonData += "\"turbidity\":" + String(turbidityValue) + ",";
    jsonData += "\"tds\":" + String(tdsValue) + ",";
    jsonData += "\"water_level\":" + String(levelValue) + ",";
    jsonData += "\"flow1\":" + String(flowRate1) + ",";
    jsonData += "\"flow2\":" + String(flowRate2) + ",";
    jsonData += "\"leak1\":\"" + leak1Status + "\",";
    jsonData += "\"leak2\":\"" + leak2Status + "\"";

    jsonData += "}";

    int code2 = https2.POST(jsonData);

    Serial.print("Supabase Response: ");
    Serial.println(code2);

    String payload = https2.getString();
    Serial.println(payload);

    https2.end();
  }

  delay(10000);
}