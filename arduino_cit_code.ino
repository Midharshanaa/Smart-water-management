#include <SoftwareSerial.h>

/* -------- Serial Ports -------- */
// GSM Module
SoftwareSerial gsm(8, 9);        // RX, TX
// ESP32 Communication
SoftwareSerial esp(10, 11);      // RX, TX (ESP32 TX -> D10)

/* -------- Sensor Values -------- */
float temperature = 0.0;
int turbidity = 0;
int tds = 0;
int level = 0;
bool leak1 = false;
bool leak2 = false;

/* -------- Thresholds (ESP32 ADC based) -------- */
float tempLimit = 35.0;
int turbidityLimit = 2000;
int tdsLimit = 100;
int levelLimit = 500;

/* -------- Flags -------- */
bool alertSent = false;

void setup()
{
  Serial.begin(9600);
  gsm.begin(9600);
  esp.begin(9600);

  Serial.println("Arduino GSM Alert System");

  delay(5000);                 // GSM boot time
  sendCommand("AT");
  sendCommand("AT+CMGF=1");     // SMS text mode
}

void loop()
{
  if (esp.available())
  {
    String data = esp.readStringUntil('\n');
    data.trim();

    Serial.print("Received: ");
    Serial.println(data);

    parseData(data);

    checkAndSendAlert();
  }
}

/* -------- Parse CSV Data from ESP32 -------- */
void parseData(String data)
{
  char buf[80];
  data.toCharArray(buf, sizeof(buf));

  char *ptr = strtok(buf, ",");
  if (!ptr) return;
  temperature = atof(ptr);

  ptr = strtok(NULL, ",");
  turbidity = atoi(ptr);

  ptr = strtok(NULL, ",");
  tds = atoi(ptr);

  ptr = strtok(NULL, ",");
  level = atoi(ptr);

  ptr = strtok(NULL, ",");
  leak1 = atoi(ptr);

  ptr = strtok(NULL, ",");
  leak2 = atoi(ptr);

  Serial.print("Parsed -> ");
  Serial.print("T: "); Serial.print(temperature);
  Serial.print(" Turb: "); Serial.print(turbidity);
  Serial.print(" TDS: "); Serial.print(tds);
  Serial.print(" Level: "); Serial.print(level);
  Serial.print(" Leak1: "); Serial.print(leak1);
  Serial.print(" Leak2: "); Serial.println(leak2);
}

/* -------- Alert Logic -------- */
void checkAndSendAlert()
{
  bool alertCondition =
    (temperature > tempLimit) ||
    (turbidity > turbidityLimit) ||
    (tds > tdsLimit) ||
    (level < levelLimit) ||
    leak1 || leak2;

    sendSMS();
    alertSent = true;
}

/* -------- GSM Functions -------- */
void sendCommand(String cmd)
{
  gsm.println(cmd);
  delay(1000);
  while (gsm.available())
    Serial.write(gsm.read());
}

void sendSMS()
{
  gsm.println("AT+CMGS=\"+919384206853\"");   // YOUR NUMBER
  delay(1000);

  gsm.println("ALERT!");
  gsm.print("Temp: "); gsm.print(temperature); gsm.println(" C");
  gsm.print("Turbidity: "); gsm.println(turbidity);
  gsm.print("TDS: "); gsm.println(tds);
  gsm.print("Water Level: "); gsm.println(level);

  if (leak1) gsm.println("Leak detected: Pipe 1");
  if (leak2) gsm.println("Leak detected: Pipe 2");

  gsm.write(26);        // CTRL+Z
  delay(5000);

  Serial.println("SMS Sent");
}
