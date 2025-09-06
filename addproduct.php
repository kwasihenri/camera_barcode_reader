<?php
    include "dbconn.php";
    if(isset($_GET["act"])){
        $action = $_GET["act"];
        if($action == "add"){
            $itemcode = mysqli_real_escape_string($conn,$_POST["itemcode"]);
            $itemname = mysqli_real_escape_string($conn,$_POST["itemname"]);
            $itemprice = mysqli_real_escape_string($conn,$_POST["itemprice"]);
            $checkSql = "SELECT * FROM products WHERE barcode = '$itemcode'";
            $checkQuery = mysqli_query($conn, $checkSql);
            if($checkQuery){
                // echo mysqli_num_rows($checkQuery);
                if(mysqli_num_rows($checkQuery)>0){
                    echo "item already added";
                }else{
                    $sql="INSERT INTO products(barcode,name,price) VALUES('$itemcode', '$itemname','$itemprice')";
                    $query=mysqli_query($conn,$sql);
                    if($query){
                        echo "added";
                    }else{
                        echo "unable to add";
                    }
                }
            }

            
        }


        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ERP Sales - Product Adder</title>
    <style>
        video, canvas { width: 100%; max-width: 480px; }
        #overlay { position: absolute; top: 0; left: 0; pointer-events: none; }
        #container { position: relative; display: inline-block; }
        #addform{
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-width: 200px;
        }
        #addform input:not(input[type="submit"]){
            margin: 5px;
        }
    </style>
</head>
<body>
    <h2>Product Adder</h2>

    <div id="container">
        <video id="video" autoplay muted playsinline></video>
        <canvas id="overlay"></canvas>
    </div>

    <audio id="beep" src="beep.mp3" preload="auto"></audio>

    <!-- <div id="manual-section">
        <input type="text" id="manualInput" placeholder="Enter barcode manually">
        <button onclick="addProduct(document.getElementById('manualInput').value)">Add</button>
    </div> -->
    <form id="addform">
        <input name="itemcode" id="itemcode" type="text" required  placeholder="Item Barcode">
        <input name="itemname" id="itemname" type="text" required placeholder="Item Name">
        <input name="itemprice" id="itemprice" type="number" step="0.01" required placeholder="Item Price">
        <input type="submit" value="Add Item">
    </form>

    <div id="product-info"></div>

    <script src="zxing.min.js"></script>
    <script>
        const codeReader = new ZXing.BrowserMultiFormatReader();
        const video = document.getElementById('video');
        const overlay = document.getElementById('overlay');
        const overlayCtx = overlay.getContext('2d');
        const beep = document.getElementById('beep');
        const addform = document.getElementById("addform");

        let lastCode = null;
        let scanCooldown = false;

        function handleResult(result) {
            const code = result.getText();
            

            if (code !== lastCode && !scanCooldown) {
                lastCode = code;
                scanCooldown = true;
                beep.play();
                drawFlash();
                // addProduct(code);
                const bbox = document.getElementById("itemcode");
                bbox.setAttribute("value",code);
                document.getElementById("itemname").focus();
                
                setTimeout(() => { scanCooldown = false }, 2000);
            }

            drawBox(result.getResultPoints());
        }

        function drawFlash() {
            overlay.style.backgroundColor = 'rgba(0,255,0,0.3)';
            setTimeout(() => overlay.style.backgroundColor = 'transparent', 100);
        }

        function drawBox(points) {
            overlayCtx.clearRect(0, 0, overlay.width, overlay.height);
            if (!points || points.length < 2) return;
            overlayCtx.beginPath();
            overlayCtx.moveTo(points[0].x, points[0].y);
            for (let i = 1; i < points.length; i++) {
                overlayCtx.lineTo(points[i].x, points[i].y);
            }
            overlayCtx.closePath();
            overlayCtx.strokeStyle = "lime";
            overlayCtx.lineWidth = 3;
            overlayCtx.stroke();
        }
        addform.addEventListener("submit", (e)=>{
            e.preventDefault();
            addProduct();
        })

        function addProduct() {
            const formData = new FormData(addform);
            const xhr =new XMLHttpRequest;
            xhr.open("POST", "addproduct.php?act=add",true);
            xhr.onload = function(){
                if(xhr.status==200 && xhr.readyState==4){
                    
                    if(xhr.responseText=="added"){
                        alert(xhr.responseText);
                        document.getElementById("itemcode").setAttribute("value","");
                    }else{
                        alert(xhr.responseText);
                        document.getElementById("itemcode").setAttribute("value","");
                    }
                }
            }
            xhr.send(formData);

            // fetch("addproduct.php?act=add", {
            //     method: "POST",
            //     data: formData
            // })
            // .then(res => res.json())
            // .then(data => {
            //     alert(data);
            // });
        }

        codeReader.decodeFromVideoDevice(null, video, (result, err) => {
            if (result) {
                handleResult(result);
            }
        });

        // Resize overlay canvas with video
        video.addEventListener('loadedmetadata', () => {
            overlay.width = video.videoWidth;
            overlay.height = video.videoHeight;
        });
    </script>
</body>
</html>
