import { HttpClient } from '@angular/common/http';
import { inject } from '@angular/core';
import { Service } from '@angular/core';
import { Observable } from 'rxjs';
import { Pokemon } from './model/pokemon';
import { ProductoCarrito } from './model/productoCarrito';
import { PedidoUsuario } from './model/pedido';

@Service()
export class ServicioTienda {
    

    ruta_server_local = "/server/";
    ruta_server_hosting = "/tienda-angular-php/server/";

    ruta_server = this.ruta_server_hosting
    private http = inject(HttpClient);



    obtenerPokemons():Observable<Pokemon[]>{
        return this.http.get<Pokemon[]>(this.ruta_server + "rest/obtener-pokemons.php")
    }


    agregarProductoCarrito(id:number, cantidad:number):Observable<string>{
        return this.http.post<string>(this.ruta_server + "rest/agregar-producto-carrito.php",
            {
                "id" : id,
                "cantidad" : cantidad
            }
        )
    }


    obtenerProductosCarrito():Observable<ProductoCarrito[]>{
        return this.http.get<ProductoCarrito[]>(this.ruta_server + "rest/obtener-productos-carrito.php")
    }


    borrarProductoCarrito(id: number) {
        return this.http.post(this.ruta_server + "rest/borrar-producto-carrito.php", 
    { "id": id }
  );
}


vaciarCarrito() {
      return this.http.get<string>(this.ruta_server + "rest/borrar-carrito.php")
    }


    registrarPedido(pedidoUsuario:PedidoUsuario):Observable<string>{
        return this.http.post<string>(this.ruta_server + "rest/registrar-pedido.php", pedidoUsuario)
    }


    obtenerPokemonPorId(id_pokemon:number):Observable<Pokemon>{
        return this.http.get<Pokemon>(this.ruta_server + "rest/obtener-pokemon-por-id.php?id=" + id_pokemon)
    }




    actualizarCantidadProductoCarrito(id:number, nuevaCantidad:number):Observable<string>{
        return this.http.post<string>(this.ruta_server + "rest/actualizar-cantidad-producto-carrito.php", 
            {
                id: id,
                cantidad: nuevaCantidad
            }
        )
    }


    



}
