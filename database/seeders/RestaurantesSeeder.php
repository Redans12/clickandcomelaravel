<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RestaurantesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('restaurantes')->delete();

        DB::table('restaurantes')->insert([
            [
                'nombre' => 'Sirloin Stockade Morelia ',
                'direccion' => 'Plaza La Huerta, Calz. La Huerta 2555',
                'telefono' => '1234567890',
                'imagen_url' => 'images/dest-b9152aee0af52e543acf57d1753a6f2fb7b815d0-f3DoePv4Vs0zYAgAhzB7Mej3NI4.jpg',
                'tipo_comida' => 'Asador',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'MULA Tacos Necios',
                'direccion' => 'Blvd. García de León 1349, Chapultepec Sur',
                'telefono' => '0987654321',
                'imagen_url' => 'images/dest-320ed65c46a02919b8df88df433f70a04f38c1f6-uVBa6FP3tfPaqubTq6ka64cWRvE.jpg',
                'tipo_comida' => 'Tacos',
                'rango_precio' => '$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 4.2,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Macazaga Cava & Grill',
                'direccion' => 'Av Acueducto 285, Vasco de Quiroga',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-48c734e9b0475328532765c25594b467dade2ab5-GVpe0Ubjvds5h86QOULqf1HGQKp.jpg',
                'tipo_comida' => 'Internacional',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
              [
                'nombre' => 'Restaurante Hickory Morelia',
                'direccion' => 'Gral. Mariano Arista 555, Chapultepec Oriente',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-a498efd1e6963af48699fb55064a4ee5002c767f-W2u1ZMni2eJIraLG0O28pnbpAGY.jpg',
                'tipo_comida' => 'Argentina',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
              ],
            [
                'nombre' => 'CUISH COCINA BOUTIQUE Morelia',
                'direccion' => 'C. de Santiago Tapia #60, Centro',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-f284900e5d569ea54c8ea428ab9cc5e97a85eb4e-HLvd9CrMIys2D5nPZhz4npVVJ0F.jpg',
                'tipo_comida' => 'Argentina',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Sirloin Stockade Morelia ',
                'direccion' => 'Plaza La Huerta, Calz. La Huerta 2555',
                'telefono' => '1234567890',
                'imagen_url' => 'images/dest-b9152aee0af52e543acf57d1753a6f2fb7b815d0-f3DoePv4Vs0zYAgAhzB7Mej3NI4.jpg',
                'tipo_comida' => 'Asador',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Salmones Morelia Suc. Siervo',
                'direccion' => 'Av Siervo de La Nacion s/n, Agustín Arriaga Rivera',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-1a9a46a7b4700524e673b2b345c82f90bcdd3e58-deT0nbHr4gyGC8Qm6pwHwgvOIJO.jpg',
                'tipo_comida' => 'Marisco',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Rústico Morelia',
                'direccion' => 'Rey Tanganxoan 660, Félix Ireta',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-a88a47e9e3add019331cf6edd968954b6901c6ae-iHja45NSWxoyHnieZp2WXDh0L8w.jpg',
                'tipo_comida' => 'Fusión',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Terrazas Morelia',
                'direccion' => 'Av. Juan Pablo ll, Plaza Terrazas #3115, Col. Santa María de Guido, Interior 7',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-6553009f8761a41d10259dec3e2d5a7f28ecd258-FpfnFugVWK5LjvfSqspRK6YiLyK.jpg',
                'tipo_comida' => 'Caribeña',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ],
                                    [
                'nombre' => 'Restaurante Salmones Morelia Suc. Río',
                'direccion' => 'Miguel de Cervantes Saavedra 718, Ventura Puente',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-53abe615bde95461d1b1e396b921de58a4cc5fd3-4tZp89VBOnXonFlYe0Is2oclS4v.jpg',
                'tipo_comida' => 'Marisco',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'fecha_creacion' => Carbon::now()
            ]

        ]);
    }
}
