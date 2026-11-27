<?php

function uploadProduk()
{

    /*
    ==========================
    TIDAK ADA FILE
    ==========================
    */

    if(

        !isset($_FILES['gambar'])

    ){

        return false;

    }


    if(

        $_FILES['gambar']['error']

        ==

        4

    ){

        return false;

    }



    $nama = $_FILES['gambar']['name'];

    $tmp = $_FILES['gambar']['tmp_name'];

    $size = $_FILES['gambar']['size'];



    /*
    ==========================
    CEK EXTENSI
    ==========================
    */

    $extensiValid = [

        'jpg',

        'jpeg',

        'png'

    ];


    $extensi = strtolower(

        pathinfo(

            $nama,

            PATHINFO_EXTENSION

        )

    );


    if(

        !in_array(

            $extensi,

            $extensiValid

        )

    ){

        alert(

            "Format gambar harus JPG, JPEG atau PNG"

        );

        return false;

    }



    /*
    ==========================
    CEK MIME TYPE
    ==========================
    */

    $mime = mime_content_type($tmp);


    $mimeValid = [

        'image/jpeg',

        'image/png'

    ];


    if(

        !in_array(

            $mime,

            $mimeValid

        )

    ){

        alert(

            "File bukan gambar"

        );

        return false;

    }



    /*
    ==========================
    CEK UKURAN
    ==========================
    */

    if(

        $size >

        2 * 1024 * 1024

    ){

        alert(

            "Ukuran gambar maksimal 2 MB"

        );

        return false;

    }




    /*
    ==========================
    CEK FOLDER
    ==========================
    */

    $folder =

        __DIR__

        .

        "/../uploads/produk/";



    if(

        !is_dir(

            $folder

        )

    ){

        mkdir(

            $folder,

            0777,

            true

        );

    }



    /*
    ==========================
    NAMA FILE BARU
    ==========================
    */

    $namaBaru =

        uniqid()

        .

        "."

        .

        $extensi;



    /*
    ==========================
    PINDAH FILE
    ==========================
    */

    $upload = move_uploaded_file(

        $tmp,

        $folder

        .

        $namaBaru

    );



    if(!$upload){

        alert(

            "Upload gambar gagal"

        );

        return false;

    }



    return $namaBaru;

}

?>