// ==UserScript==
// @name        Teamskeet Actiontag script
// @match        https://app.reptyle.com/movies/*
// @grant        GM_xmlhttpRequest
// @grant        nsafeWindow
// @version     1.1.3
// @license     MIT
// @author      Bjorn
// @namespace https://greasyfork.org/users/984905
// @require http://media.lan/scripts/source/ScriptReq/Additional.js?931690
// @description 4/28/2026, 6:34:22 AM
// ==/UserScript==


; (function ()
{


  waitForElement('.watch-button', el =>
  {

    var antItemElement = el.parentNode;
    var newButton = antItemElement.cloneNode(true)

    var watchBtn = newButton.querySelector(".watch-button")
    watchBtn.setAttribute("onclick", 'getVideoInfo()')

    var spans = newButton.querySelectorAll("span")
    spans[1].textContent = "Get Json Info"

    var btnGroup = antItemElement.parentNode
    btnGroup.appendChild(newButton)
    console.log(btnGroup)

  })


  function getInfoPlusActionTag()
  {
    getVideoInfo(false)
  }
  // Ensure script runs only after DOM is ready
  function getVideoInfo()
  {
    // Example: Change background color
    let people = []
    let markers = []
    let genreList = []
    let actorList = []

    var tagContainer = document.querySelector(".movie-details-desktop-container")
    console.log(tagContainer)
    if (tagContainer === null)
    {
      moreBtn = document.querySelector('[data-tooltip="More"]')
      moreBtn.click()
    }


    var playerEl = document.querySelector(".video-player")
    pcs = playerEl.poster.split('/')
    len = pcs.length
    i = len - 3

    startFilename = pcs[i]
    var studioEl = document.querySelector(".series-logo")
    studioName = studioEl.getElementsByTagName("img")[0].alt
    console.log(studioName)


    videofilename = studioName.toLowerCase() + '_' + startFilename+'_';

    console.log(videofilename)
    var titleElement = document.querySelector("head > title")
    title = titleElement.innerText
    console.log(title)


    var castElement = document.querySelector(".movie-bg-player-model-container")
    var actorEls = castElement.querySelectorAll('[style^="margin-right"]')
    for (var i = 0; i < actorEls.length; i++)
    {
      var actor = actorEls[i].innerText

      actorList.push(actor.trim())
    }




    tagel = document.querySelector(".tag-wrapper")
    g = tagel.querySelectorAll('span')
    for (var i = 0; i < g.length; i++)
    {
      genre = g[i].innerText
      genreList.push(genre)
    }


    // pro = document.getElementsByClassName('vjs-progress-holder')
    // Lentext = pro[0].getAttribute('aria-valuetext')
    // lenSplit = Lentext.split(' of ')
    // Videolength = lenSplit[1]
    // d = document.querySelectorAll('.ActorImage-BackgroundBox')
    // for (var i = 0; i < d.length; i++) {
    //   var parent = d[i].parentElement
    //   actor = parent.innerText
    //   actorList.push(actor)
    // }



    // var VideoList = document.querySelectorAll('.vjs-marker')
    // if (VideoList !== null) {
    //   for (var i = 0; i < VideoList.length; i++) {
    //     markerName = VideoList[i].getAttribute('data-tip')
    //     position = VideoList[i].getAttribute('position')
    //     markers.push({
    //       Marker: markerName,
    //       Position: position
    //     })
    //   }
    // }

    if (studioName == "PervMom")
    {
      studioName = "Perv Mom"
    }
      if (studioName == "BadMilfs")
    {
      studioName = "Bad Milfs"
    }

    people = {
      Network: 'Team Skeet',
      VideoName: title,
      // VideoLen: Videolength,
      Studio: studioName,
      // Markers: markers,
      Genre: genreList,
      Actors: actorList,
      video_file: videofilename

    }
    data = {
      action: 'saveJson',
      class: 'WebHelper',
      site: 'reptyle',
      text: JSON.stringify(people)
    }
    console.log(people)
    console.log(data)
    saveToLocalServer('process.php', data, 'Saved Markers')
  }

  function removeMarkerButton()
  {
    b = document.getElementById('MarkerButton')
  }
  // function saveToText(Formdata, action) {
  //   var b = null
  //   if (action === 'saveAdulttimeSubtitle') {
  //     toastText = 'Saved Subtitles'
  //   }
  //   if (action === 'saveAdulttimeJson') {
  //     toastText = 'Saved Action Tag Data'
  //     b = document.getElementById('MarkerButton')
  //   }
  //   var jsonstr = JSON.stringify(Formdata)
  //   jsonstr = encodeURIComponent(jsonstr)
  //   GM_xmlhttpRequest({
  //     method: 'POST',
  //     url: 'http://media.lan/plex/process.php',
  //     data: encodeURI('class=Forms&action=' + action + '&text=' + jsonstr),
  //     headers: {
  //       'Content-Type': 'application/x-www-form-urlencoded'
  //     }
  //   })
  //   showToast(toastText, 3000, b)
  // }
  unsafeWindow.getVideoInfo = getVideoInfo
  // unsafeWindow.getVideoLinks = getSubtitle
})()
