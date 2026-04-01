<!-- Filter Section -->

{{-- <div class="welcome-text-box" style="margin-top:15px;">
    <div class="filter-options">

        <label class="filter-item veg">
            <input type="radio" name="food_type" value="veg"
                {{ $vegNonVeg == 'Veg' ? 'checked' : '' }}>
            <span>Veg</span>
        </label>

        <label class="filter-item nonveg">
            <input type="radio" name="food_type" value="nonveg"
                {{ $vegNonVeg == 'Non-Veg' ? 'checked' : '' }}>
            <span>Non-Veg</span>
        </label>

    </div>
</div> --}}

<div class="welcome-text-box" style="margin-top:15px;">
    <div class="filter-options">

        <label class="filter-item veg">
            <input type="radio" name="food_type" value="Veg"
                class="food-type-filter"
                {{ $vegNonVeg == 'Veg' ? 'checked' : '' }}>
            <span>Veg</span>
        </label>

        <label class="filter-item nonveg">
            <input type="radio" name="food_type" value="Non-Veg"
                class="food-type-filter"
                {{ $vegNonVeg == 'Non-Veg' ? 'checked' : '' }}>
            <span>Non-Veg</span>
        </label>

    </div>
</div>