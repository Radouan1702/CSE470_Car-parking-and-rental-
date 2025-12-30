# Feature #16: Quick Start Guide

## 🚀 One Command to Deploy

```bash
php artisan migrate
```

That's it! The rating system is now active.

---

## 📍 Where to Access

### Rate a Booking
- After completing a parking booking
- Click "Rate Your Experience" button
- Or visit: `/ratings/{bookingId}/parking/create`

### View Ratings
- Visit any provider's profile
- See ratings at the bottom
- Or visit: `/ratings/user/{userId}`

---

## 💻 Code Integration

### In Booking Views
```blade
<!-- After booking completed -->
<a href="{{ route('ratings.create', ['bookingId' => $booking->id, 'bookingType' => 'parking']) }}" class="btn">
    Rate Your Experience
</a>
```

### In Provider Profile
```blade
<!-- Show rating summary -->
<div class="rating-summary">
    <span class="avg">{{ $provider->user->getAverageRating() ?? 'New' }}/5.0</span>
    <span class="count">({{ $provider->user->getRatingsCount() }} ratings)</span>
</div>

<!-- Link to detailed ratings -->
<a href="{{ route('ratings.user-ratings', ['userId' => $provider->user->id]) }}">
    View All Ratings
</a>
```

---

## 🎯 Features at a Glance

| Feature | Location |
|---------|----------|
| **Rate Booking** | `/ratings/{bookingId}/parking/create` |
| **View Ratings** | `/ratings/user/{userId}` |
| **Edit Rating** | `/ratings/{rating}/edit` |
| **Delete Rating** | Inline delete button on ratings page |
| **Average Rating** | `$user->getAverageRating()` |
| **Total Ratings** | `$user->getRatingsCount()` |

---

## 📊 What Users See

When rating a booking, they can:
1. ⭐ Select 1-5 stars
2. ✅ Check detailed feedback (on_time, cleanliness, condition, communication)
3. 💬 Add an optional written review
4. 📤 Submit

When viewing a user's ratings profile, they see:
1. 👤 User profile info
2. ⭐ Average rating with visual stars
3. 📈 Rating distribution chart
4. 💭 All individual reviews with dates
5. ✏️ Edit/Delete buttons for own ratings

---

## 🔧 Database

**Table**: `ratings`
- Stores all user ratings
- Linked to bookings (parking_requests or rental_requests)
- Tracks who rated whom
- Includes detailed feedback fields

---

## ✅ Quality Checklist

- ✅ Full CRUD operations
- ✅ Authorization & Security
- ✅ Beautiful responsive UI
- ✅ Proper validation
- ✅ Efficient database queries
- ✅ Comprehensive documentation
- ✅ Ready for production

---

## 🆘 Troubleshooting

### Ratings table not created?
```bash
php artisan migrate
```

### Authorization denied error?
Ensure you're the person who made the booking (rater_id).

### Can't edit a rating?
Ensure you're logged in as the user who created the rating.

---

## 📖 Full Documentation

See **RATING_SYSTEM_DOCUMENTATION.md** for:
- Complete feature overview
- Database schema details
- API integration points
- Future enhancements
- Testing procedures

---

**Status**: ✅ Ready to use!
