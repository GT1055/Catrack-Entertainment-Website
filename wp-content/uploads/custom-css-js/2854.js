<!-- start Simple Custom CSS and JS -->
 

<script>
  function initFreshChat() {
    window.fcWidget.init({
      token: "d9839a8e-b78d-4a86-bd1f-9587e6c34423",
      host: "https://wchat.in.freshchat.com"
    });
  }
  function initialize(i,t){var e;i.getElementById(t)?initFreshChat():((e=i.createElement("script")).id=t,e.async=!0,e.src="https://wchat.in.freshchat.com/js/widget.js",e.onload=initFreshChat,i.head.appendChild(e))}function initiateCall(){initialize(document,"freshchat-js-sdk")}window.addEventListener?window.addEventListener("load",initiateCall,!1):window.attachEvent("load",initiateCall,!1);
</script>
<!-- end Simple Custom CSS and JS -->
