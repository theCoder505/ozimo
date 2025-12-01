const express = require("express");
const path = require("path");
const https = require("https")
var app = express();
// var server = app.listen(process.env.PORT || 3001, function () {
//   console.log("Server is running...");
// });

const cors = require("cors");
const corsOption = {
  origin : 'https://ozimo.co.uk',
  credential:true,
  methods: ['GET', 'POST']
};

app.use(cors(corsOption));


const fs = require("fs");

const options = {
  key: fs.readFileSync('C:/xampp/apache/conf/www.ozimo.co.uk.key'),
  cert:fs.readFileSync('C:/xampp/apache/conf/www.ozimo.co.uk.crt')
}


var server = https.createServer(options, app).listen(3000, ()=> {
  console.log("running https");
});


// https.createServer(options, app).listen(3000, ()=> {
//   console.log("running https");
// });

const fileUpload = require("express-fileupload");
const io = require("socket.io")(server, {
  cors: {
    origin: "https://ozimo.co.uk",
    methods: ["GET", "POST"],
    credentials: true,
  },
  allowEIO3: true,
});
app.use(express.static(path.join(__dirname, "")));
var userConnections = [];






io.on("connection", (socket) => {
  console.log("socket id is ", socket.id);






// pptx things 
socket.on('togglePPTX', ({ toggled }) => {
  console.log('Toggling PPTX');
  socket.broadcast.emit('togglePPTX', { toggled });
});

socket.on('addSlideRequest', () => {
  io.emit('newSlideAdded');
  console.log('New Slide');
});

socket.on('removeSlideRequest', (index) => {
  io.emit('slideRemoved', index);
  console.log('Slide removed');
});

socket.on('navigateToSlide', (newSlideIndex) => {
  io.emit('navigateToSlide', newSlideIndex);
  console.log('activating ' + newSlideIndex);
});



socket.on('textAdded', ({ id, text, textColor, fontSize }) => {
  console.log('Text added');
  io.emit('textAdded', { id: id, text: text, textColor: textColor, fontSize });
});


socket.on('boldToggled', ({ contentID, textContent, isBold }) => {
  console.log(`Received boldToggled event for ID: ${contentID}, isBold: ${isBold}`);
  io.emit('boldToggled', { contentID, textContent, isBold });
});


socket.on('textColorChanged', ({ elementId, color }) => {
  console.log('Text color changed:', color);
  io.emit('textColorChanged', { elementId, color });
});


socket.on('dragPositionChanged', ({ id, x, y }) => {
  console.log('Dragging to ID: ' + id);
  io.emit('updateDragPosition', { id, x, y });
});


socket.on('clearSlide', () => {
  console.log('Clearing Slide');
  io.emit('clearActivatedSlide');
});


socket.on('imageUploaded', ({ uniqueId, imageUrl }) => {
  console.log('Image uploaded!');
  io.emit('gotImageUploaded', { id: uniqueId, imageUrl: imageUrl });
});

socket.on('imageResized', ({ uniqueId, newWidth, newHeight }) => {
  console.log(`Image resized - Id: ${uniqueId}, Width: ${newWidth}, Height: ${newHeight}`);
  io.emit('imageResized', { uniqueId, newWidth, newHeight });
});

socket.on('textResized', ({ uniqueId, newWidth, newHeight, fontSize }) => {
  console.log(`Text resized - Size: ${fontSize}`);
  io.emit('textResized', { uniqueId, newWidth, newHeight, fontSize });
});


socket.on('imageRemoved', ({ imageId }) => {
  console.log('Removing Image');
  io.emit('imageRemoved', { imageId });
});

socket.on('textContentChanged', ({ elementId, updatedText }) => {
  console.log('Text content changing to: ' + updatedText);
  io.emit('textContentChanged', { elementId, updatedText });
});


socket.on('draw', ({ lastX, lastY, currentX, currentY }) => {
  console.log('Sketching received: X: ' + currentX + ', Y: ' + currentY);
  socket.broadcast.emit('newDrawing', { lastX, lastY, currentX, currentY });
});


socket.on('setPenNewColor', ({ passedColor }) => {
  console.log('Pen Color: ' + passedColor);
  io.emit('setPenNewColor', { color: passedColor });
});

socket.on('setRange', ({ range }) => {
  console.log(`Range:  + ${range}`);
  io.emit('setRange', { range });
});
































  socket.on("userconnect", (data) => {
    console.log("Working userconnent", data.displayName, data.meetingid, data.displayOtherUserImage);
    var other_users = userConnections.filter(
      (p) => p.meeting_id == data.meetingid
    );
    userConnections.push({
      connectionId: socket.id,
      user_id: data.displayName,
      user_image: data.displayOtherUserImage,
      meeting_id: data.meetingid,
    });



    var userCount = userConnections.length;
    console.log(userCount);
    other_users.forEach((v) => {
      socket.to(v.connectionId).emit("inform_others_about_me", {
        other_user_id: data.displayName,
        other_user_image: data.displayOtherUserImage,
        connId: socket.id,
        userNumber: userCount,
      });
    });
    socket.emit("inform_me_about_other_user", other_users);
  });
  socket.on("SDPProcess", (data) => {
    socket.to(data.to_connid).emit("SDPProcess", {
      message: data.message,
      from_connid: socket.id,
    });
  });






  socket.on("sendMessage", (msg) => {
    console.log(msg);
    var mUser = userConnections.find((p) => p.connectionId == socket.id);
    if (mUser) {
      var meetingid = mUser.meeting_id;
      var from = mUser.user_id;
      var list = userConnections.filter((p) => p.meeting_id == meetingid);
      list.forEach((v) => {
        socket.to(v.connectionId).emit("showChatMessage", {
          from: from,
          message: msg,
        });
      });
    }
  });
  socket.on("fileTransferToOther", (msg) => {
    console.log(msg);
    var mUser = userConnections.find((p) => p.connectionId == socket.id);
    if (mUser) {
      var meetingid = mUser.meeting_id;
      var from = mUser.user_id;
      var list = userConnections.filter((p) => p.meeting_id == meetingid);
      list.forEach((v) => {
        socket.to(v.connectionId).emit("showFileMessage", {
          username: msg.username,
          meetingid: msg.meetingid,
          filePath: msg.filePath,
          fileName: msg.fileName,
        });
      });
    }
  });

  socket.on("disconnect", function () {
    var disUser = userConnections.find((p) => p.connectionId == socket.id);
    if (disUser) {
      var meetingid = disUser.meeting_id;
      userConnections = userConnections.filter(
        (p) => p.connectionId != socket.id
      );
      var list = userConnections.filter((p) => p.meeting_id == meetingid);
      list.forEach((v) => {
        var userNumberAfUserLeave = userConnections.length;
        socket.to(v.connectionId).emit("inform_other_about_disconnected_user", {
          connId: socket.id,
          uNumber: userNumberAfUserLeave,
        });
      });
    }
    console.log("Disconnected! Remaining Users: " + userConnections.length);
  });

  // <!-- .....................HandRaise .................-->
  socket.on("sendHandRaise", function (data) {
    var senderID = userConnections.find((p) => p.connectionId == socket.id);
    console.log("senderID :", senderID.meeting_id);
    if (senderID.meeting_id) {
      var meetingid = senderID.meeting_id;
      // userConnections = userConnections.filter(
      //   (p) => p.connectionId != socket.id
      // );
      var list = userConnections.filter((p) => p.meeting_id == meetingid);
      list.forEach((v) => {
        var userNumberAfUserLeave = userConnections.length;
        socket.to(v.connectionId).emit("HandRaise_info_for_others", {
          connId: socket.id,
          handRaise: data,
        });
      });
    }
  });
  // <!-- .....................HandRaise .................-->
});

app.use(fileUpload());
app.post("/attachimg", function (req, res) {
  var data = req.body;
  var imageFile = req.files.zipfile;
  console.log(imageFile);
  var dir = "public/attachment/" + data.meeting_id + "/";
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir);
  }

  imageFile.mv(
    "public/attachment/" + data.meeting_id + "/" + imageFile.name,
    function (error) {
      if (error) {
        console.log("couldn't upload the image file , error: ", error);
      } else {
        console.log("Image file successfully uploaded");
      }
    }
  );
});
