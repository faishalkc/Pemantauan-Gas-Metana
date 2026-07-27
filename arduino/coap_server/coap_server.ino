#include <WiFi.h>
#include <coap-simple.h>
#include <HTTPClient.h>

// Konfigurasi WiFi
const char *ssid = "";
const char *password = "";

// URL PHP untuk menyimpan data ke database
const char *serverURL = "/simpan_data.php"; // Ganti dengan IP server Anda

// Inisialisasi UDP dan CoAP
WiFiUDP udp;
Coap coap(udp);

// Variabel penyimpanan data
float gasValue = 0.0;
float bandwidthValue = 0.0;
float delayTransmission = 0.0;
bool firstPayloadReceived = false;
int firstPayloadSizeBits = 0;

void sendDataToServer() {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(serverURL);
        http.addHeader("Content-Type", "application/x-www-form-urlencoded");

        String postData = "gas=" + String(gasValue, 2) +
                          "&bandwidth=" + String(bandwidthValue, 4) +
                          "&delay_transmission=" + String(delayTransmission, 4);

        int httpResponseCode = http.POST(postData);
        if (httpResponseCode > 0) {
            Serial.println("Data berhasil dikirim ke server");
        } else {
            Serial.println("Gagal mengirim data ke server");
        }
        http.end();
    }
}

void callbackGet(CoapPacket &packet, IPAddress ip, int port) {
    Serial.println("Permintaan GET diterima!");

    // Mengubah payload ke String
    String receivedData = String((char *)packet.payload, packet.payloadlen);
    Serial.println("Data yang diterima: " + receivedData);

    // Ekstrak nilai gas
    int gasIndex = receivedData.indexOf("\"ppm\":");
    if (gasIndex != -1) {
        int endIndex = receivedData.indexOf(",", gasIndex);
        if (endIndex == -1) endIndex = receivedData.indexOf("}", gasIndex);
        gasValue = receivedData.substring(gasIndex + 6, endIndex).toFloat();
    }

    // Mencari apakah payload mengandung transmission_delay
    int delayIndex = receivedData.indexOf("\"transmission_delay\":");
    if (delayIndex != -1) {
        int endIndex = receivedData.indexOf("}", delayIndex);
        if (endIndex != -1) {
            String delayString = receivedData.substring(delayIndex + 21, endIndex);
            delayTransmission = delayString.toFloat();
        }

        // Hitung bandwidth hanya jika payload pertama sudah diterima
        if (firstPayloadReceived && delayTransmission > 0) {
            bandwidthValue = firstPayloadSizeBits / (delayTransmission / 1000.0);  // Konversi ms ke s
        } else {
            bandwidthValue = 0.0;
        }

        sendDataToServer(); // Kirim data ke database
    } else {
        // Ini payload pertama
        firstPayloadSizeBits = packet.payloadlen * 8;  // Konversi ke bit
        firstPayloadReceived = true;
    }

    // Kirim respons ke client
    coap.sendResponse(ip, port, packet.messageid, "OK", 2);
}

void setup() {
    Serial.begin(115200);
    WiFi.begin(ssid, password);

    Serial.print("Menghubungkan ke WiFi...");
    while (WiFi.status() != WL_CONNECTED) {
        delay(500);
        Serial.print(".");
    }
    Serial.println("\nWiFi terhubung!");
    Serial.print("Alamat IP ESP32: ");
    Serial.println(WiFi.localIP());

    // Jalankan server CoAP
    coap.start();
    coap.server(callbackGet, "sensor");

    Serial.println("Server CoAP berjalan di port 5683");
}

void loop() {
    coap.loop();
}