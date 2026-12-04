import { Component } from '@angular/core';
import { PedidoUsuario } from '../model/pedido';
import { FormsModule, ɵInternalFormsSharedModule } from '@angular/forms';
import { ServicioTienda } from '../servicio-tienda';
import { Route, Router } from '@angular/router';

@Component({
  imports: [FormsModule],
  selector: 'app-pedido',
  styleUrl: './pedido.css',
  templateUrl: './pedido.html',
})
export class Pedido {

  pedidoUsuario:PedidoUsuario = new PedidoUsuario()

  regexp_nombre_completo = /^[\p{L}\s'-]{2,120}$/u
regexp_direccion = /^[\p{L}\p{N}\s.,\-\/#ºª]{5,200}$/u
regexp_telefono = /^\+?[0-9\s\-]{7,15}$/
regexp_fragil = /^(true|false|1|0)$/i
regexp_tipo_tarjeta = /^[\p{L}\s\-]{2,30}$/u
regexp_numero_tarjeta = /^[0-9]{13,19}$/
regexp_pass = /^[0-9]{3,4}$/
regexp_titular_tarjeta = /^[\p{L}\s'-]{2,120}$/u

  constructor(private servicioTienda:ServicioTienda, private router:Router){}

  registrarPedido(){

    //alert("mandar datos a un servicio rest, mirar consola")
    console.log(this.pedidoUsuario)

    if (!this.regexp_nombre_completo.test(this.pedidoUsuario.nombre_completo)) {
  alert("nombre incorrecto");
  return;
}

if (!this.regexp_direccion.test(this.pedidoUsuario.direccion)) {
  alert("dirección incorrecta");
  return;
}

if (!this.regexp_telefono.test(this.pedidoUsuario.telefono)) {
  alert("teléfono incorrecto");
  return;
}

if (!this.regexp_fragil.test(String(this.pedidoUsuario.fragil))) {
  alert("valor de frágil incorrecto");
  return;
}

if (!this.regexp_tipo_tarjeta.test(this.pedidoUsuario.tipo_tarjeta)) {
  alert("tipo de tarjeta incorrecto");
  return;
}

const numeroTarjetaLimpio = this.pedidoUsuario.numero_tarjeta.replace(/[\s-]/g, "");
if (!this.regexp_numero_tarjeta.test(numeroTarjetaLimpio)) {
  alert("número de tarjeta incorrecto");
  return;
}

if (!this.regexp_pass.test(this.pedidoUsuario.pass)) {
  alert("código de seguridad incorrecto");
  return;
}

if (!this.regexp_titular_tarjeta.test(this.pedidoUsuario.titular_tarjeta)) {
  alert("titular de la tarjeta incorrecto");
  return;
}

    //si no hay errores de validacion:
    this.servicioTienda.registrarPedido(this.pedidoUsuario).subscribe(res => this.respuestaRegistrarPedido(res))
  }



  respuestaRegistrarPedido(res:string){
    alert(res)
    this.router.navigate(["pokemons"])
  }

}
