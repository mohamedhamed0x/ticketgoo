<div>
    <div id="map" style="height: 400px; width: 100%;"></div>
    <input type="hidden" id="latitude" name="lat" value="{{ $lat ?? '' }}">
    <input type="hidden" id="longitude" name="lng" value="{{ $lng ?? '' }}">
</div>
@push('footer')

    <script>
        let map;
        let marker;

        function initMap() {
            const initialLat = parseFloat(document.getElementById('latitude').value) || 31;
            const initialLng = parseFloat(document.getElementById('longitude').value) || 31;

            // Initialize the map with the given center
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: initialLat, lng: initialLng },
                zoom: 8,
            });

            // If there are initial coordinates, place the marker
                const initialLocation = { lat: initialLat, lng: initialLng };
                marker = new google.maps.Marker({
                    position: initialLocation,
                    map: map,
                });

            // Add a click listener to place or move the marker
            map.addListener('click', function(event) {
                placeMarker(event.latLng);
            });
        }

        function placeMarker(location) {
            if (marker) {
                // Move the existing marker to the new location
                marker.setPosition(location);
            } else {
                // Create a new marker if it doesn't exist
                marker = new google.maps.Marker({
                    position: location,
                    map: map,
                });
            }

            // Update the hidden input fields with the new coordinates
            document.getElementById('latitude').value = location.lat();
            document.getElementById('longitude').value = location.lng();
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCfNbY4ldFKy2apqzKoQmR7arfGypZHI3I&callback=initMap" async defer></script>


    <script>
        function updateMarkerPosition(lat, lng) {
            var newPosition = { lat: parseFloat(lat), lng: parseFloat(lng) };

            // Update the marker position
            marker.setPosition(newPosition);

            // Optionally, re-center the map
            map.setCenter(newPosition);
        }

        // Example function to simulate AJAX request
        function fetchNewCoordinates(cityId) {
            // Example AJAX request
            $.ajax({
                url: '{{route('get-city-location')}}', // Replace with your endpoint URL
                method: 'GET',
                data: { city_id: cityId }, // Send the city ID with the request
                dataType: 'json',
                success: function(response) {
                    // Convert lat and lng to numbers
                    console.log(response);
                    var newLat = parseFloat(response.lat);
                    var newLng = parseFloat(response.lng);
                    // Update the hidden input fields with the new coordinates
                    document.getElementById('latitude').value = newLat;
                    document.getElementById('longitude').value = newLng;
                    // Update marker position
                    updateMarkerPosition(newLat, newLng);
                },
                error: function(error) {
                    console.error('Error fetching new coordinates:', error);
                }
            });
        }
        $('#city_id').on('change', function() {
            var selectedCityId = $(this).val(); // Get the selected city ID
            fetchNewCoordinates(selectedCityId); // Fetch and update marker position
        });
        // Call this function whenever you want to update the marker position
        // fetchNewCoordinates();

    </script>
@endpush
