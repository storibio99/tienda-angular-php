//necesario para listar los productos con su cantidad en el carrito

import { Pokemon } from "./pokemon";

export class ProductoCarrito{
    producto:Pokemon = {} as Pokemon
    cantidad: number = 1
}