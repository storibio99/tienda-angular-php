import { Component, signal } from '@angular/core';
import { Pokemon } from '../model/pokemon';
import { ServicioTienda } from '../servicio-tienda';
import { ActivatedRoute } from '@angular/router';

@Component({
  imports: [],
  selector: 'app-pokemon-detalles',
  styleUrl: './pokemon-detalles.css',
  templateUrl: './pokemon-detalles.html',
})
export class PokemonDetalles {

  id_pokemon:number = -1
  pokemon = signal<Pokemon>(new Pokemon())

  constructor(private servicioTienda:ServicioTienda, private activatedRoute:ActivatedRoute){}

    ngOnInit():void{
      //para recibir la id que mandamos cuando hacemos click en ver detalles
      this.id_pokemon = Number (this.activatedRoute.snapshot.paramMap.get("id") )

      this.servicioTienda.obtenerPokemonPorId(this.id_pokemon).subscribe(res => this.procesarRespuesta(res))
    }

    procesarRespuesta(res:Pokemon){
      alert("Pokemon recibido, mira consola")
      this.pokemon.set(res)
      console.log(res)
    }

    agregarAlCarrito(pokemon:Pokemon) {

    if(pokemon.cantidad === undefined){
      pokemon.cantidad = 1
    }

    //alert("agregar al carrito id: " + pokemon.id + " cantidad " + pokemon.cantidad)

    this.servicioTienda.agregarProductoCarrito(pokemon.id, pokemon.cantidad).subscribe(
      res => this.respuestaCarrito(res)
     );
  }


  respuestaCarrito(res:string){
    //alert(res)
  }


  cambiarCantidad(pokemon:Pokemon,nueva_cantidad: number) {
  //alert("nueva cantidad: " + nueva_cantidad)
  pokemon.cantidad = nueva_cantidad
}


}
