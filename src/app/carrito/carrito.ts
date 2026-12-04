import { Component, signal } from '@angular/core';
import { ProductoCarrito } from '../model/productoCarrito';
import { ServicioTienda } from '../servicio-tienda';
import { Route, Router } from '@angular/router';


@Component({
  imports: [],
  selector: 'app-carrito',
  styleUrl: './carrito.css',
  templateUrl: './carrito.html',
})
export class Carrito {

  productosCarrito = signal<ProductoCarrito[]>([])

  constructor(private servicioTienda: ServicioTienda, private router:Router){}

  ngOnInit(){
    this.listarProductosCarrito()
  }


  listarProductosCarrito(){
    this.servicioTienda.obtenerProductosCarrito().subscribe(res => this.productosCarrito.set(res))
  }


  borrarProducto(id: number) {
    this.servicioTienda.borrarProductoCarrito(id).subscribe({
      next: () => {
        // Eliminamos el producto de la vista al instante sin necesidad de recargar
        this.productosCarrito.update(lista => 
          lista.filter(pc => pc.producto.id !== id)
        );
      },
      error: (err) => {
        console.error('Error al borrar el producto del carrito:', err);
      }
    });
  }


 cambiarCantidad(pc:ProductoCarrito, nuevaCantidad:number){
  //alert("cantidad: " + nuevaCantidad + "id: " + pc.producto.id)
  this.servicioTienda.actualizarCantidadProductoCarrito(pc.producto.id, nuevaCantidad).subscribe(res => this.procesarRespuestaCambiarCantidadProductoCarrito(res))
 }

 procesarRespuestaCambiarCantidadProductoCarrito(res:string){
  //alert(res)
 }


 vaciarCarrito(){
  this.servicioTienda.vaciarCarrito().subscribe( res => this.respuestaVaciarCarrito(res))

}


respuestaVaciarCarrito(res:string){
  //alert(res)
  //navegar de nuevo al listado de productos
  this.router.navigate(["pokemons"])
}


realizarPedido(){
    if (this.productosCarrito().length === 0){
      //alert("agrega por lo menos un producto al carrito")
      return
    }
    this.router.navigate(["pedido"])
}



}
