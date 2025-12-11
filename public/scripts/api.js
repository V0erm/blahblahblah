/**
 * @OA\Get(
 *     path="/api/pokemons",
 *     summary="Get 10 random Pokémons",
 *     @OA\Response(
 *         response=200,
 *         description="List of 10 Pokémons",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="sprite", type="string")
 *             )
 *         )
 *     )
 * )
 */

function getRandomId() {
    return Math.floor(Math.random() * 151) + 1;
  }
  
  async function loadPokemons() {
    const container = document.getElementById("poke-container");
    container.innerHTML = "<p>Завантаження...</p>";
  
    try {
      const promises = Array.from({ length: 10 }, () => {
        const id = getRandomId();
        return fetch(`https://pokeapi.co/api/v2/pokemon/${id}`).then(res => res.json());
      });
  
      const pokemons = await Promise.all(promises);
  
      container.innerHTML = pokemons.map(pokemon => `
        <div class="poke-card">
          <img src="${pokemon.sprites.front_default}" alt="${pokemon.name}">
          <div class="poke-card-title">${pokemon.name.toUpperCase()}</div>
        </div>
      `).join("");
  
    } catch (error) {
      container.innerHTML = `<p style="color:red;">Помилка: ${error.message}</p>`;
    }
  }
  
  // 
  window.addEventListener("DOMContentLoaded", loadPokemons);
  