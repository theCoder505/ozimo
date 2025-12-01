const express = require("express");
const path = require("path");
const https = require("https");
var app = express();


// var server = app.listen(process.env.PORT || 3000, function () {
// });

const cors = require("cors");
const corsOption = {
  origin: 'https://ozimo.co.uk',
  credential: true,
  methods: ['GET', 'POST']
};

app.use(cors(corsOption));


const fs = require("fs");

const options = {
  key: fs.readFileSync('C:/xampp/apache/conf/www.ozimo.co.uk.key'),
  cert: fs.readFileSync('C:/xampp/apache/conf/www.ozimo.co.uk.crt')
}


var server = https.createServer(options, app).listen(3000, () => {
  console.log("running https");
});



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
  console.log('running server...');


  // pptx things 
  socket.on('togglePPTX', ({ user_meet_id, toggled }) => {
    socket.broadcast.emit('togglePPTX', { reciver_meet_id: user_meet_id, toggled });
  });


  socket.on('draw', ({ lastX, lastY, currentX, currentY, canvasId, conference_id }) => {
    console.log(lastX, lastY, currentX, currentY, canvasId);
    io.emit('newDrawing', { lastX, lastY, currentX, currentY, canvasId, reciver_meet_id: conference_id });
  });


  socket.on('changePenColor', ({ passedColor, conference_id }) => {
    io.emit('changePenColor', { newColor: passedColor, reciver_meet_id: conference_id });
  });

  socket.on('changePenSize', ({ currSize, conference_id }) => {
    io.emit('changePenSize', { newSize: currSize, reciver_meet_id: conference_id });
  });

  socket.on('passPptxSerial', ({ frameSerial, conference_id }) => {
    io.emit('showPptx', { frameSerial, reciver_meet_id: conference_id });
  });

  socket.on('nextPrevSlide', ({passedType, conference_id}) => {
    io.emit('fetchSlideShow', {passedSlideNumber:passedType, reciver_meet_id: conference_id});
  })

  socket.on('enableEraser', (conference_id) => {
    io.emit('enableEraser', {reciver_meet_id: conference_id});
  })

  socket.on('showBackground', (yesOrNo) => {
    console.log('ShowBG: ' + yesOrNo);
    io.emit('showBackground', yesOrNo);
  })














  //chatting
  socket.on('sendText', ({ message_Val, sender_id, send_text_to, sender_img, user_fname }) => {
    io.emit("notifyMsg", ({ sender_id, user_fname }));
    io.emit('showMessage', ({ message_Val, sender_id, send_text_to, sender_img, user_fname }));
  });











  // direct call 
  socket.on("performCall", ({ callto, callingBySerial, callername, conference_id }) => {
    console.log(callto, callingBySerial, callername, conference_id );
    io.emit("ringACall", ({ callto, callingBySerial, callername, conference_id }));
  });

















  // video conference things 
  socket.on("userconnect", (data) => {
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
  });

  // <!-- .....................HandRaise .................-->
  socket.on("sendHandRaise", function (data) {
    var senderID = userConnections.find((p) => p.connectionId == socket.id);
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
  var dir = "public/attachment/" + data.meeting_id + "/";
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir);
  }

  imageFile.mv(
    "public/attachment/" + data.meeting_id + "/" + imageFile.name,
    function (error) {
      if (error) {
      } else {
      }
    }
  );
});
