# Sistem Pemantauan Gas Metana

Sistem pemantauan gas metana berbasis Internet of Things (IoT) yang memanfaatkan sensor MQ-5, NodeMCU ESP8266, ESP32, serta protokol komunikasi **CoAP (Constrained Application Protocol)** untuk mengirimkan data sensor menuju aplikasi berbasis web secara real-time.

Sistem ini dikembangkan untuk memantau konsentrasi gas metana, menyimpan riwayat data ke database, serta menampilkan hasil pemantauan melalui dashboard web yang interaktif.

## Screenshot

### Dashboard

<img width="1920" height="1080" alt="Screenshot (635)" src="https://github.com/user-attachments/assets/93514335-7478-4221-957b-f6f320cff05e" />

### Grafik Monitoring

<img width="1920" height="1080" alt="Screenshot (640)" src="https://github.com/user-attachments/assets/46a70f55-97e4-40e9-b69e-cc4499663a9f" />

### Riwayat Data

<img width="1920" height="1080" alt="Screenshot (637)" src="https://github.com/user-attachments/assets/9aa7f7b0-2f65-45db-8b7c-8c9601da3b94" />

### Login

<img width="1920" height="1080" alt="Screenshot (634)" src="https://github.com/user-attachments/assets/7504f2de-d86c-4f5a-a25e-e3d809e6772c" />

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

## Arsitektur Sistem

```
Sensor MQ-5
      │
      ▼
CoAP Client
(NodeMCU ESP8266)
      │
      │ CoAP (UDP)
      ▼
ESP32
(CoAP Server)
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
2. CoAP Client (NodeMCU ESP8266) mengolah hasil pembacaan sensor.
3. Data dikirim menggunakan protokol CoAP melalui jaringan Wi-Fi.
4. CoAP Server (ESP32) menerima data dan menyimpannya ke database MySQL melalui PHP.
5. Website menampilkan data monitoring dan grafik secara real-time.
6. Sistem juga mencatat transmission delay sebagai parameter evaluasi komunikasi.

## Tujuan Pengembangan

Proyek ini dikembangkan sebagai implementasi Internet of Things (IoT) dengan memanfaatkan protokol CoAP sebagai alternatif komunikasi yang ringan untuk perangkat dengan sumber daya terbatas. Selain melakukan pemantauan gas metana, sistem juga digunakan untuk mengevaluasi performa komunikasi melalui pengukuran transmission delay.

## Catatan

Proyek ini merupakan implementasi sistem monitoring IoT yang mengintegrasikan perangkat keras, protokol komunikasi CoAP, database MySQL, dan aplikasi web dalam satu ekosistem pemantauan berbasis web.
