#include <ESP8266WiFi.h>
#include <coap-simple.h>
#include <WiFiUdp.h>

// Pin sensor MQ-5
const int sensorPin = A0;

// Konstanta sensor
const float RL = 10.0;  // Resistor beban dalam kΩ
const float R0 = 10.0;  // Resistansi referensi (sesuaikan setelah kalibrasi)

// Parameter kurva untuk gas Metana (CH4) dari datasheet MQ-5
const float m = -0.38;
const float b = 1.5;

// Kredensial Wi-Fi
const char *ssid = "";
const char *password = "";

// Alamat IP dan port dari CoAP Server
const char* coapServer = "";
const int coapPort = 5683;

WiFiClient wifiClient;
WiFiUDP udp;
Coap coap(udp, coapPort);

float delayTime = 0;

void setup() {
  // Memulai komunikasi serial
  Serial.begin(115200);
  delay(1000);

  // Menghubungkan ke Wi-Fi
  WiFi.begin(ssid, password);
  Serial.print("Menghubungkan ke Wi-Fi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.print(".");
  }
  Serial.println("Terhubung ke Wi-Fi");
}

void loop() {
  float startSendTime = micros();  // Menyimpan waktu mulai pengiriman pertama

  // Baca nilai sensor MQ-5
  int sensorValue = analogRead(sensorPin);
  float voltage = (sensorValue / 1023.0) * 5.0;
  float RS = RL * (5.0 - voltage) / voltage;
  float ratio = RS / R0;
  float ppm = pow(10, ((log10(ratio) - b) / m));

  // Kirim data pertama ke server CoAP tanpa client_delay
  sendCoapData(ppm);

  // Hitung delay transmission (selisih waktu antara pengiriman data pertama dan kedua)
  float transmissionDelay = (micros() - startSendTime) / 1000;

  // Tunggu sejenak sebelum mengirimkan data kedua (delay transmission)
  delay(2000);  // Tunggu 2 detik sebelum pengiriman data kedua
  
  sendTransmissionDelay(transmissionDelay);  // Kirimkan data kedua (delay transmission)

  // Tunggu 13 detik sebelum pengiriman berikutnya
  delay(13000);
}

void sendCoapData(float ppm) {
  // Format data pertama sebagai JSON tanpa client_delay
  String jsonData = "{\"ppm\": ";
  jsonData += String(ppm, 2);  // Membatasi nilai ppm dengan 2 digit desimal
  jsonData += "}";

  Serial.println("");
  Serial.println("Mengirimkan data pertama ke server CoAP...");
  Serial.println("Data yang diterima dari client: " + jsonData);

  // Menyiapkan parameter untuk send()
  IPAddress serverIP;
  serverIP.fromString(coapServer);

  // Menggunakan send() dengan metode PUT, tipe Confirmable (COAP_CON)
  uint8_t *payload = (uint8_t*)jsonData.c_str();
  size_t payloadLength = jsonData.length();

  // Mengirim data pertama ke server CoAP menggunakan metode PUT dan tipe Confirmable
  coap.send(serverIP, coapPort, "sensor", COAP_CON, COAP_PUT, NULL, 0, payload, payloadLength, COAP_APPLICATION_JSON);
}

void sendTransmissionDelay(float transmissionDelay) {
  // Format data delay transmission
  String jsonData = "{\"transmission_delay\": ";
  jsonData += String(transmissionDelay, 4);  // Membatasi nilai delay transmission dengan 4 digit desimal
  jsonData += "}";

  // Kirim data delay transmission ke server CoAP
  Serial.println("Mengirimkan delay transmission ke server CoAP...");
  Serial.println("Data yang diterima dari client: " + jsonData);

  // Kirim data delay transmission
  IPAddress serverIP;
  serverIP.fromString(coapServer);
  uint8_t *payload = (uint8_t*)jsonData.c_str();
  size_t payloadLength = jsonData.length();

  // Menggunakan send() dengan metode PUT, tipe Confirmable (COAP_CON)
  coap.send(serverIP, coapPort, "sensor", COAP_CON, COAP_PUT, NULL, 0, payload, payloadLength, COAP_APPLICATION_JSON);
}