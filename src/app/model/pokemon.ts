export class Pokemon{

    id: number = -1;
    nombre?: string;
    numero_pokedex?: number;
    tipo_principal?: string;
    tipo_secundario?: string | null;
    precio?: number;
    stock?: number;
    nivel?: number;
    es_shiny?: number;
    descripcion?: string;
    fecha_registro?: Date | string;

    //campos extra solo cliente
    cantidad:number = 1

}