# EVSU Venue Reservation System

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](./LICENSE)

A venue reservation system backed by a MySQL database (`evsu_venue_reservation`), with integrated PayPal and Maya sandbox payment workflows and Infobip SMS notifications.

---

## Table of Contents

- [Prerequisites](#prerequisites)
- [Database Setup](#database-setup)
- [Default Admin Credentials](#default-admin-credentials)
- [Payment Gateway Testing (Sandbox)](#payment-gateway-testing-sandbox)
  - [PayPal Sandbox](#paypal-sandbox)
  - [Maya Sandbox](#maya-sandbox)
- [SMS Notifications (Infobip)](#sms-notifications-infobip)
- [License](#license)

---

## Prerequisites

- **MySQL** (or MariaDB) installed and accessible via the `mysql` CLI
- The `evsu_venue_reservation.sql` dump file from this repository

---

## Database Setup

### 1. Create the Database

Run the following command in your terminal to create the database:

```bash
mysql -u root -p -e "CREATE DATABASE evsu_venue_reservation;"
```

*(Alternatively, open the MySQL shell with `mysql -u root -p` and execute `CREATE DATABASE evsu_venue_reservation;` directly.)*

### 2. Import the SQL Dump

Navigate to the folder containing `evsu_venue_reservation.sql`, then import it:

```bash
mysql -u root -p evsu_venue_reservation < evsu_venue_reservation.sql
```

---

## Default Admin Credentials

> **Warning:** These credentials are for local development and testing only. Change the default admin password before deploying to production.

| Role  | Username | Password     |
| ----- | -------- | ------------ |
| Admin | `admin`  | `Admin@1234` |

---

## Payment Gateway Testing (Sandbox)

### PayPal Sandbox

Use these sandbox personal accounts when testing PayPal checkout flows:

| Email                                   | Password     |
| --------------------------------------- | ------------ |
| `sb-rl4fb29166156@personal.example.com` | `!s2b+%Sc`   |
| `jamesreid123@personal.example.com`     | `James@2024` |

### Maya Sandbox

**Public API Key (Maya Sandbox Documentation):**

```text
pk-Z0OSzLvIcOI2UIvDhdTGVVfRSSeiGStnceqwUE7n0Ah
```

**E-Wallet Test Account**

| Field    | Value         |
| -------- | ------------- |
| Username | `09193890579` |
| Password | `Password@1`  |
| OTP      | `123456`      |

**Test Card (Mock Visa — 3DS Enrolled, Success)**

| Field           | Value              |
| --------------- | ------------------ |
| Card Number     | `4012001037167778` |
| Expiry Date     | `12/2027`          |
| CVV / CSC       | `990`              |

---

## SMS Notifications (Infobip)

> **Note:** Infobip free trial accounts limit outbound SMS delivery to up to **5 verified recipient numbers**. Only phone numbers registered and verified in the connected Infobip account will receive test SMS messages during development.

---

## License

This project is licensed under the [MIT License](./LICENSE).
