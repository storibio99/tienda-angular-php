import { Routes } from '@angular/router';
import { Pokemons } from './pokemons/pokemons';
import { PokemonDetalles } from './pokemon-detalles/pokemon-detalles';
import { Carrito } from './carrito/carrito';
import { Pedido } from './pedido/pedido';

export const routes: Routes = [
    {path : "pokemons", component: Pokemons},
    {path : "pokemon-detalles/:id", component: PokemonDetalles},
    {path : "carrito", component: Carrito},
    {path : "pedido", component: Pedido}
];
