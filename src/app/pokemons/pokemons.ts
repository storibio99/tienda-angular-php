import { Component, inject, signal, Signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Pokemon } from '../model/pokemon';
import { Router } from '@angular/router';
import { FormsModule } from '@angular/forms';

@Component({
  imports: [FormsModule],
  selector: 'app-pokemons',
  styleUrl: './pokemons.css',
  templateUrl: './pokemons.html',
})
export class Pokemons {


  cantidad: number = -1;
  pokemons = signal<Pokemon[]>([])

  private servicioTienda = inject(ServicioTienda)
  private router = inject(Router)


  ngOnInit(){
    this.servicioTienda.obtenerPokemons().subscribe( res => this.listarPokemons(res) )
  }



  listarPokemons(res:Pokemon[]):void{
    //codigo para mostrar los libros
    //alert("pokemons recibidos, mira consola")
    console.log(res)
    this.pokemons.set(res) //asigna los libros recibidos al array de libros creados al principio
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



  verDetalles(id:number){
    this.router.navigate(["pokemon-detalles", id])
  }


  cambiarCantidad(pokemon:Pokemon,nueva_cantidad: number) {
  //alert("nueva cantidad: " + nueva_cantidad)
  pokemon.cantidad = nueva_cantidad
}



}
