# 📘 Booking System API – Laravel

A simple, scalable **Booking System API** built using **Laravel**, following clean architecture principles:

- Service Pattern
- Form Request Validation
- API Resources
- Response Trait
- Concurrency-safe booking (max 2 per time-slot per day)

---

## 🚀 Features

### 🗓 Date Selection
Users can select any available date (current or future) for booking.

### ⏰ Time Slot Availability
- Time slots are defined inside `config/time_slots.php`
- Each time slot allows **maximum 2 bookings per day**
- Overbooked slots are not returned as available

### 📝 Booking Form
Fields:
- `name`
- `email`
- `message` (optional)
- `date`
- `time_slot`

### ⚙ Booking Restrictions
- A time slot can be booked **only twice per day**
- Prevents overbooking using database transactions + `lockForUpdate()`
- Validates email & all required fields

---

## 🏗 Tech Stack

| Component | Used                           |
|----------|--------------------------------|
| Framework | Laravel 11 / 12                |
| DB | MySQL / PHP ^8.2              |
| Architecture | Service Pattern                |
| Validation | Form Request                   |
| API Format | API Resources + Response Trait |


---

## ⚙ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/miladul/booking-system-api.git
cd booking-system-api 
```

## 2. Install Dependencies
```bash
 composer install 
 ```

## 3. Setup Environment File
```bash
cp .env.example .env
php artisan key:generate
```

## 4. Configure Database in .env
```bash
DB_DATABASE=booking_system
DB_USERNAME=root
DB_PASSWORD=

```

## 5. Run Migrations
```angular2html
php artisan migrate
```

## 6. Run Development Server
```angular2html
php artisan serve
```

## 🗂 Time Slot Configuration
### Modify available slots in:

```config/time_slots.php```
```angular2html
return [
    'slots' => [
        '09:00-10:00',
        '10:00-11:00',
        '11:00-12:00',
        '14:00-15:00',
        '15:00-16:00',
    ],
    'max_bookings_per_slot_per_day' => 2,
];

```

## 🔌 API Endpoints
### 📌 1. Get Available Time Slots
#### Example:
```angular2html
GET /api/time-slots?date=YYYY-MM-DD
```
#### Response:
```angular2html
{
  "status": "success",
  "message": "Time slots for 2025-12-20",
  "data": [
    {
      "slot": "09:00-10:00",
      "available": true,
      "remaining": 2,
      "booked": 0
    },
    {
      "slot": "10:00-11:00",
      "available": false,
      "remaining": 0,
      "booked": 2
    }
  ]
}

```

### 📌 2. Create a Booking
```angular2html
POST /api/bookings
```
#### Request Body:
```angular2html
{
  "name": "Tara",
  "email": "tara@example.com",
  "date": "2025-12-20",
  "time_slot": "10:00-11:00",
  "message": "I want this time slot."
}
```
#### Success Response:
```angular2html
{
  "status": "success",
  "message": "Booking created successfully",
  "data": {
    "id": 15,
    "name": "Tara",
    "email": "tara@example.com",
    "message": "I want this time slot.",
    "date": "2025-12-20",
    "time_slot": "10:00-11:00",
    "created_at": "2025-12-10 17:00:00"
  }
}

```

#### If slot is full:
```angular2html
{
  "status": "error",
  "message": "Selected time slot is fully booked for this date."
}
```
