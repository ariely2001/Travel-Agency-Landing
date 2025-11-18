<?php get_header(); ?>

<div class="landing-section">
    <h2>Quick Search</h2>
    <div class="search-form form-container">
        <form id="quick-search-form" data-webhook="quick_search" method="post">
            <div class="form-group">
                <label for="search-query">Search Query</label>
                <input type="text" id="search-query" name="search_query" class="required" placeholder="What are you looking for?" required>
            </div>
            <div class="form-group">
                <label for="search-category">Category</label>
                <select id="search-category" name="search_category" class="required" required>
                    <option value="">Select a category</option>
                    <option value="flights">Flights</option>
                    <option value="hotels">Hotels</option>
                    <option value="tours">Tours</option>
                    <option value="activities">Activities</option>
                </select>
            </div>
            <div class="form-group">
                <label for="search-location">Location</label>
                <input type="text" id="search-location" name="search_location" placeholder="Where?">
            </div>
            <button type="submit" class="btn">Search</button>
            <div class="form-feedback"></div>
        </form>
    </div>
</div>

<div class="landing-section">
    <h2>Flight Finder</h2>
    <div class="flight-finder form-container">
        <form id="flight-finder-form" data-webhook="flight_finder" method="post">
            <div class="form-group">
                <label for="departure-airport">Departure Airport</label>
                <input type="text" id="departure-airport" name="departure_airport" class="required" placeholder="e.g., JFK" required>
            </div>
            <div class="form-group">
                <label for="arrival-airport">Arrival Airport</label>
                <input type="text" id="arrival-airport" name="arrival_airport" class="required" placeholder="e.g., LAX" required>
            </div>
            <div class="form-group">
                <label for="departure-date">Departure Date</label>
                <input type="date" id="departure-date" name="departure_date" class="required" required>
            </div>
            <div class="form-group">
                <label for="return-date">Return Date</label>
                <input type="date" id="return-date" name="return_date">
            </div>
            <div class="form-group">
                <label for="passengers">Passengers</label>
                <select id="passengers" name="passengers">
                    <option value="1">1 Passenger</option>
                    <option value="2">2 Passengers</option>
                    <option value="3">3 Passengers</option>
                    <option value="4">4+ Passengers</option>
                </select>
            </div>
            <div class="form-group">
                <label for="flight-class">Class</label>
                <select id="flight-class" name="flight_class">
                    <option value="economy">Economy</option>
                    <option value="premium">Premium Economy</option>
                    <option value="business">Business</option>
                    <option value="first">First Class</option>
                </select>
            </div>
            <button type="submit" class="btn">Find Flights</button>
            <div class="form-feedback"></div>
        </form>
    </div>
</div>

<div class="landing-section">
    <h2>Hotel & Tour Filters</h2>
    <div class="hotel-tour-filters form-container">
        <form id="hotel-tour-filters-form" data-webhook="hotel_tour_filters" method="post">
            <div class="form-group">
                <label for="destination">Destination</label>
                <input type="text" id="destination" name="destination" class="required" placeholder="Where do you want to go?" required>
            </div>
            <div class="form-group">
                <label for="check-in">Check-in Date</label>
                <input type="date" id="check-in" name="check_in" class="required" required>
            </div>
            <div class="form-group">
                <label for="check-out">Check-out Date</label>
                <input type="date" id="check-out" name="check_out" class="required" required>
            </div>
            <div class="form-group">
                <label for="guests">Number of Guests</label>
                <select id="guests" name="guests">
                    <option value="1">1 Guest</option>
                    <option value="2">2 Guests</option>
                    <option value="3">3 Guests</option>
                    <option value="4">4+ Guests</option>
                </select>
            </div>
            <div class="form-group">
                <label for="property-type">Property Type</label>
                <select id="property-type" name="property_type" multiple>
                    <option value="hotel">Hotel</option>
                    <option value="resort">Resort</option>
                    <option value="apartment">Apartment</option>
                    <option value="villa">Villa</option>
                </select>
            </div>
            <div class="form-group">
                <label for="price-range">Price Range</label>
                <select id="price-range" name="price_range">
                    <option value="">Any Price</option>
                    <option value="budget">Budget ($0-$100)</option>
                    <option value="mid-range">Mid-range ($100-$200)</option>
                    <option value="luxury">Luxury ($200+)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="amenities">Amenities</label>
                <div>
                    <input type="checkbox" id="wifi" name="amenities[]" value="wifi">
                    <label for="wifi">WiFi</label>
                </div>
                <div>
                    <input type="checkbox" id="parking" name="amenities[]" value="parking">
                    <label for="parking">Parking</label>
                </div>
                <div>
                    <input type="checkbox" id="pool" name="amenities[]" value="pool">
                    <label for="pool">Pool</label>
                </div>
                <div>
                    <input type="checkbox" id="gym" name="amenities[]" value="gym">
                    <label for="gym">Gym</label>
                </div>
            </div>
            <button type="submit" class="btn">Search Hotels & Tours</button>
            <div class="form-feedback"></div>
        </form>
    </div>
</div>

<div class="landing-section">
    <h2>Contact Form</h2>
    <div class="contact-form form-container">
        <form id="contact-form" data-webhook="contact_form" method="post">
            <div class="form-group">
                <label for="contact-name">Full Name</label>
                <input type="text" id="contact-name" name="name" class="required" placeholder="Your full name" required>
            </div>
            <div class="form-group">
                <label for="contact-email">Email Address</label>
                <input type="email" id="contact-email" name="email" class="required" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label for="contact-phone">Phone Number</label>
                <input type="tel" id="contact-phone" name="phone" class="phone" placeholder="+1 (555) 123-4567">
            </div>
            <div class="form-group">
                <label for="contact-subject">Subject</label>
                <select id="contact-subject" name="subject" class="required" required>
                    <option value="">Select a subject</option>
                    <option value="general">General Inquiry</option>
                    <option value="booking">Booking Question</option>
                    <option value="support">Technical Support</option>
                    <option value="feedback">Feedback</option>
                    <option value="partnership">Partnership</option>
                </select>
            </div>
            <div class="form-group">
                <label for="contact-message">Message</label>
                <textarea id="contact-message" name="message" class="required" rows="5" placeholder="How can we help you?" required></textarea>
            </div>
            <div class="form-group">
                <label for="contact-preference">Preferred Contact Method</label>
                <select id="contact-preference" name="contact_preference">
                    <option value="email">Email</option>
                    <option value="phone">Phone</option>
                    <option value="both">Both</option>
                </select>
            </div>
            <div class="form-group">
                <input type="checkbox" id="newsletter" name="newsletter" value="yes">
                <label for="newsletter">Subscribe to our newsletter for updates and special offers</label>
            </div>
            <button type="submit" class="btn">Send Message</button>
            <div class="form-feedback"></div>
        </form>
    </div>
</div>

<?php get_footer(); ?>