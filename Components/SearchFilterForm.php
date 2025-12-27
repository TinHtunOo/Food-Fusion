
<form  id="filterForm"   class=" w-full max-w-4xl mx-auto px-4  pt-6 pb-3 rounded-xl flex flex-col gap-4 md:flex-row md:items-end md:justify-between">

  <!-- Search Bar -->
  <div class="flex-1 ">
    <label for="search" class="block text-sm font-medium text-white text-shadow-md text-shadow-black  mb-1">Search Recipes</label>
    <input type="text" name="search" id="search" placeholder="e.g. Pasta, Biryani" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
      class="w-full border border-gray-300 bg-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
  </div>

  <!-- Cooking Difficulty Filter -->
  <div>
    <label for="difficulty" class="block text-sm font-medium text-white text-shadow-md text-shadow-black  mb-1">Cooking Difficulty</label>
    <select name="difficulty" id="difficulty"
      class="w-full text-gray-900 text-base border border-gray-300 bg-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
      <option value="">All</option>
      <option value="1" >Easy</option>
      <option value="2" >Medium</option>
      <option value="3" >Hard</option>
      <option value="4" >Very Hard</option>
      <option value="5">Expert</option> 
    </select>
  </div>

  <!-- Dietary Preference Filter -->
  <div>
    <label for="diet" class="block text-sm font-medium text-white text-shadow-md text-shadow-black  mb-1">Dietary Preference</label>
    <select name="dietary" id="diet" 
      class="w-full border text-gray-900 text-base border-gray-300 bg-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
      <option value="">All</option>
      <option value="1" >Vegan</option>
      <option value="2" >Vegetarian</option>
      <option value="3" >Gluten-Free</option>
      <option value="4" >Keto</option>
      <option value="5" >Paleo</option>
      <option value="6" >High-Protein</option>
    </select>
  </div>
<!-- Cuisine Type Filter -->
<div>
            <label for="cuisine" class="block text-sm font-medium  text-white text-shadow-md text-shadow-black  mb-1">Cuisine</label>
            <select id="cuisine" name="cuisine" class="mt-1 block w-full bg-white px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-teal-500 focus:border-teal-500 sm:text-sm">
                <option value="">All</option>
                <option value="1">Italian</option>
<option value="2">Mexican</option>
<option value="3">Indian</option>
<option value="4">Thai</option>
<option value="5">French</option>
<option value="6">Greek</option>
<option value="7">American</option>
<option value="8">Chinese</option>
<option value="9">Japanese</option>
<option value="10">Spanish</option>
<option value="11">Middle Eastern</option>
<option value="12">Peruvian</option>
<option value="13">British</option>
<option value="14">Hungarian</option>
<option value="17">Seafood</option>
<option value="18">German</option>

            </select>
        </div>

  <!-- Search Button -->
  <div>
    <button type="submit"
      class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold px-6 py-2 rounded-lg transition">
      Search
    </button>
  </div>

</form>
