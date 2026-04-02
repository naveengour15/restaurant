{{-- 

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
</div> --}}
<div class="welcome-text-box" style="margin-top:15px;">
    <div class="filter-options single-toggle">

        <input type="radio" id="veg" name="food_type" value="Veg"
            class="food-type-filter"
            {{ $vegNonVeg == 'Veg' ? 'checked' : '' }}>

        <input type="radio" id="nonveg" name="food_type" value="Non-Veg"
            class="food-type-filter"
            {{ $vegNonVeg == 'Non-Veg' ? 'checked' : '' }}>

        <label for="veg" class="toggle-option veg">Veg</label>
        <label for="nonveg" class="toggle-option nonveg">Non-Veg</label>

        <div class="toggle-slider"></div>

    </div>
</div>

<style>

.single-toggle {
  position: relative;
    width: 136px;
      height: 30px;
  background: #eee;
  border-radius: 50px;
  display: flex;
  align-items: center;
  padding: 5px;
  font-family: sans-serif;
}

/* Hide radio */
.single-toggle input {
  display: none;
}

/* Labels */
.toggle-option {
  flex: 1;
  text-align: center;
  z-index: 2;
  cursor: pointer;
  font-weight: 600;
  font-size: 12px;
}

/* Slider */
.toggle-slider {
  position: absolute;
       width: 60px;
    height: 20px;
  background: white;
  border-radius: 50px;
  top: 5px;
  left: 5px;
  transition: 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

/* Veg active */
#veg:checked ~ .toggle-slider {
  left: 5px;
  background: #4CAF50;
}

/* NonVeg active */
#nonveg:checked ~ .toggle-slider {
  left: 50%;
  background: #E53935;
}

/* Text color active */
#veg:checked ~ .veg {
  color: #fff;
}

#nonveg:checked ~ .nonveg {
  color: #fff;
}

</style>