let localStream;
let peerConnection;
const servers = {
  iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
};

// Expose la fonction globalement
window.startVideoCall = function(userId) {
  window.location.href = `/call/${userId}`;
};

window.setupCall = function () {
  navigator.mediaDevices.getUserMedia({ video: true, audio: true })
    .then(stream => {
      localStream = stream;
      document.getElementById('localVideo').srcObject = stream;

      peerConnection = new RTCPeerConnection(servers);
      stream.getTracks().forEach(track => peerConnection.addTrack(track, stream));

      // gérer remote stream
      peerConnection.ontrack = (event) => {
        document.getElementById('remoteVideo').srcObject = event.streams[0];
      };
    }).catch(error => {
      alert('Erreur accès caméra : ' + error.message);
    });
};

window.endCall = function () {
  if (peerConnection) peerConnection.close();
  if (localStream) {
    localStream.getTracks().forEach(track => track.stop());
  }
  window.location.href = '/dashboard';
};
