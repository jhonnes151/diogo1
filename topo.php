<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Site Sobre Cachorros</title>

    <style>

        .corpo {
             display: flex;
            flex-wrap: wrap;      /* quebra linha quando acabar espaço */
            justify-content: center;
            padding: 20px;
        }
        body {
       
            gap: 50px;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
           
          
            background-color: #f7f7f7;
        }
        header {
            display: block;
            background-color: #264653;
            padding: 20px;
            text-align: center;
            color: #fff;
        }

        h2 {
            color: #264653;
        }
      

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 400px;
            padding: 20px;
            margin: 50px auto;
            width: 310px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
            /* main flutuante */
            position: relative;
            z-index: 2;
        }
        #anuncio {
            background-color: #e9c46a;
            padding: 15px;
            border-radius: 8px;
            display: none;
            margin-top: 10px;
        }
        button {
            background-color: #264653;
            border: none;
            padding: 10px 15px;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
        }

        a {
            text-decoration: none;
            color: #ecececff;
            background-color: #264653 ;
            padding: 5px;
            border-radius: 5px ;
            font-weight: bold;
        }

        button:hover {
            background-color: #21867a;
        }
        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            
            background-color: #264653;
            padding: 20px;
            text-align: center;
            color: #fff;
        }
    </style>

 </head>
<body>

<header>
    <h1><?= $topoH1 ?></h1>
    <p><?= $topoP ?></p>
</header>