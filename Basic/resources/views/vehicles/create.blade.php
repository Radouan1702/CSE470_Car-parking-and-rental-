<form method="POST" action="/vehicle/store">
    @csrf

    <input name="vehicle_type" placeholder="Vehicle Type"><br>
    <input name="model" placeholder="Model"><br>
    <input name="capacity" placeholder="Capacity"><br>
    <input name="pickup_location" placeholder="Pickup Location"><br>
    <input name="hourly_rate" placeholder="Hourly Rate"><br>

    <button type="submit">Save Vehicle</button>
</form>
