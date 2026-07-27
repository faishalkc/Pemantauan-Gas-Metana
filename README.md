# Sistem Pemantauan Gas Metana Berbasis Web dengan Protokol Komunikasi CoAP

Sistem pemantauan gas metana berbasis Internet of Things (IoT) yang memanfaatkan sensor MQ-5, NodeMCU ESP8266, serta protokol komunikasi **CoAP (Constrained Application Protocol)** untuk mengirimkan data sensor menuju aplikasi berbasis web secara real-time.

Sistem ini dikembangkan untuk memantau konsentrasi gas metana, menyimpan riwayat data ke database, serta menampilkan hasil pemantauan melalui dashboard web yang interaktif.

## Fitur

- Monitoring kadar gas metana secara real-time
- Komunikasi menggunakan protokol CoAP
- Implementasi CoAP Client dan CoAP Server
- Dashboard monitoring berbasis web
- Grafik histori hasil pemantauan
- Penyimpanan data ke database MySQL
- Manajemen data hasil monitoring
- Manajemen akun pengguna
- Pengukuran transmission delay komunikasi CoAP

## Teknologi yang Digunakan

### Perangkat Keras

- NodeMCU ESP8266
- Sensor Gas MQ-5

### Perangkat Lunak

- Arduino IDE
- PHP
- MySQL
- Bootstrap
- Chart.js
- CoAP Simple Library
- ESP8266WiFi
- WiFiUDP

## Arsitektur Sistem

```
Sensor MQ-5
      │
      ▼
NodeMCU ESP8266
      │
      │ CoAP (UDP)
      ▼
CoAP Server
      │
      ▼
Database MySQL
      │
      ▼
Website Monitoring
```

## Struktur Proyek

```
arduino/
├── coap_client/
└── coap_server/

web/
├── halaman/
├── css/
├── js/
├── databases/
└── index.php
```

## Fitur Website

- Dashboard monitoring
- Monitoring data secara real-time
- Grafik hasil pembacaan sensor
- Riwayat data
- Tambah, ubah, dan hapus data
- Manajemen akun pengguna

## Cara Kerja Sistem

1. Sensor MQ-5 membaca konsentrasi gas metana.
2. NodeMCU ESP8266 mengolah hasil pembacaan sensor.
3. Data dikirim menggunakan protokol CoAP melalui jaringan Wi-Fi.
4. Server menerima data dan menyimpannya ke database MySQL.
5. Website menampilkan data monitoring dan grafik secara real-time.
6. Sistem juga mencatat transmission delay sebagai parameter evaluasi komunikasi.

## Tujuan Pengembangan

Proyek ini dikembangkan sebagai implementasi Internet of Things (IoT) dengan memanfaatkan protokol CoAP sebagai alternatif komunikasi yang ringan untuk perangkat dengan sumber daya terbatas. Selain melakukan pemantauan gas metana, sistem juga digunakan untuk mengevaluasi performa komunikasi melalui pengukuran transmission delay.

## Catatan

Proyek ini merupakan implementasi sistem monitoring IoT yang mengintegrasikan perangkat keras, protokol komunikasi CoAP, database MySQL, dan aplikasi web dalam satu ekosistem pemantauan berbasis web.
