<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP ajax</title>
  <script src="http://code.jquery.com/jquery-1.6.2.min.js"></script>
  <script>
  $(document).ready(function() {
    $('#send').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqwrite.php",
        data: data,
      }).success(function(data, dataType) {
        alert(data);
      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });
    $('#read').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqread.php",
        data: data,
      }).success(function(data, dataType) {
	       document.getElementById( "request1" ).value = data ;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });

    $('#scrape').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqscrape.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });
    $('#html').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqhtml.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });


    $('#entry').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqentry.php",
        data: data,
      }).success(function(data, dataType) {
	       document.getElementById( "request1" ).value = data ;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });
    $('#select').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),        
        'delno' : $('#delno').val(),


    
    };
      $.ajax({
        type: "POST",
        url: "sqselect.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });

    $('#search').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),        
        'srch' : $('#srch').val(),


    
    };
      $.ajax({
        type: "POST",
        url: "sqsrch.php",
        data: data,
      }).success(function(data, dataType) {
	       document.getElementById( "request1" ).value = data ;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });

    $('#last').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),        
        'delno' : $('#delno').val(),


    
    };
      $.ajax({
        type: "POST",
        url: "sqlast.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });


    $('#random').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),        
        'delno' : $('#delno').val(),


    
    };
      $.ajax({
        type: "POST",
        url: "sqrandom.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });


    $('#readhtml').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqread.php",
        data: data,
      }).success(function(data, dataType) {
            var smp=document.getElementById("inbox");
            smp.innerHTML = data;

      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });

    $('#delete').click(function() {
      var data = {
        'request' : $('#request').val(),
        'action' : $('#action').val(),
        'delno' : $('#delno').val(),
    
    };
      $.ajax({
        type: "POST",
        url: "sqdelete.php",
        data: data,
      }).success(function(data, dataType) {
               var smp=document.getElementById("request1");
               smp.innerHTML = data;



      }).error(function(XMLHttpRequest, textStatus, errorThrown) {
        alert('Error : ' + errorThrown);
      });
      return false;
    });


  });
  </script>




</head>
<body>
  <h1>AJAXからsqliteを実験する</h1>

  <form method="post">
    <p><input id="send" value="DB書き込み" type="submit" /></p>
    <p><input id="read" value="DB読み出し" type="submit" />
    <p><input id="scrape" value="スクレイピング" type="submit" />
    <p><input id="html" value="html格納" style="font:20pt MS ゴシック;width:200px; height:50px"type="submit" /></p>
    <p><input id="entry" value="エントリー読み出し" type="submit" /></p>

    <p><input id="search" value="検索" type="submit" />
    <textarea name="srch" id="srch" cols="20" rows="1">検索文字</textarea></p>


    <p><input id="readhtml" value="DBhtml読み出し" type="submit" /></p>
    <p><textarea name="request" id="request" cols="80" rows="10" placeholder="URLまたは記事を記述"></textarea></p>
    <p><textarea name="request1" id="request1" cols="80" rows="30">読み出し領域</textarea></p>
    <p><input id="select" value="選択" type="submit" /></p>
    <p><input id="last" value="最後" type="submit" /></p>
    <p><input id="delete" value="削除" type="submit" /></p>
    <p><textarea name="delno" id="delno" cols="10" rows="1">id no</textarea></p>
    <p><input id="random" value="ランダム"style="font:20pt MS ゴシック;width:200px; height:50px" type="submit" /></p>
     <p id="inbox"></p>
  </form>
</body>
</html>