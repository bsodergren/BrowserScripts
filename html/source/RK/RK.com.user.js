// ==UserScript==
// @name        RealityKings.com
// @match      https://site-ma.realitykings.com/scene/*
// @match   https://site-ma.digitalplayground.com/scene/*
// @grant        GM_xmlhttpRequest
// @grant        nsafeWindow
// @license     MIT
// @namespace https://greasyfork.org/users/984905
// @require http://media.lan/scripts/source/ScriptReq/VideoMetadata.js?629047
// @require http://media.lan/scripts/source/ScriptReq/Additional.js?476082
// @version     1.7.5
// @author      Bjorn
// @description 5/14/2026, 8:26:35 AM
// ==/UserScript==

class realitykings extends VideoMetaData
{

	getVideoLen()
	{
		// this.VideoLen = '';
		var displayLenEl = document.querySelector(".vjs-duration-display")
		var videoLen = this.timeToSeconds(displayLenEl.innerText)
		// this.addMetatag("VideoLen", videoLen)
	}

	getVideoFile()
	{


		var downloadList = document.querySelectorAll('head > meta');
		downloadList.forEach((el) =>
		{
			if (el.name == 'dti.url')
			{
				var urlstr = el.content.split('/');
				this.video_file = urlstr[urlstr.length - 1] + '_1080p.mp4';
					this.addMetatag("video_file", this.video_file)
				return true;
			}
		});
	}

	getVideoGenreList()
	{
		var divList = document.querySelectorAll('.sc-vdkjux-0');
		divList.forEach((divEl) =>
		{
			this.genreList.push(divEl.innerHTML);

		});
			this.addMetatag("Genre", this.genreList)

				return true;
	}

	getVideoTitle()
	{
		var hElement = document.querySelector('.sc-1b6bgon-3');
		this.title = hElement.innerHTML;
			this.addMetatag("VideoName", this.title)
				return true;

	}

	getVideoActors()
	{
		var hElement = document.querySelectorAll('.sc-1b6bgon-8');

		hElement.forEach((hel) =>
		{
			var actorName = hel.innerHTML;
			this.actorList.push(actorName);
			// console.log(videoTitle + ' = ' + titletxt);

		});

			this.addMetatag("Actors", this.actorList)
				return true;

	}

	// getActionTags()
	// {
	// 	var t = document.querySelectorAll(".sc-2t5ssm-2")
	// 	t.forEach((el) =>
	// 	{
	// 		var titleEl = el.querySelectorAll(".sc-2t5ssm-4")
	// 		// console.log(titleEl[0])
	// 		var tagTitle = titleEl[0].innerText
	// 		var timeNodes = el.querySelectorAll(".sc-2t5ssm-7")
	// 		timeNodes.forEach((tNode) =>
	// 		{
	// 			var timeCode = tNode.innerText;
	// 			this.markers.push({
	// 				Marker: tagTitle,
	// 				timeCode: this.timeToSeconds(timeCode)
	// 			})
	// 			// this.markers.push({[this.timeToSeconds(timeCode)]: tagTitle})
	// 		});
	// 	})
	// }
}

(function ()
{
	waitForElement('div > a.active', (el) =>
	{
		var markerBtn = el.cloneNode(true);
		markerBtn.classList.remove('active');
		markerBtn.innerHTML = 'Get Data';
		markerBtn.removeAttribute('href');
		markerBtn.onclick = getVideoInfo;
		el.parentNode.appendChild(markerBtn);
	});

	function getVideoInfo()
	{
		MetaData = new realitykings();
		// console.log(MetaData.people )
		MetaData.getVideoDetails();
		// console.log(MetaData.people )
		MetaData.getActionTags();
		MetaData.getVideoFile();
		// console.log(MetaData.people )

		// MetaData.getVideoActors();
		// MetaData.getVideoTitle();
		// MetaData.getVideoGenreList();
		//  MetaData.people = {
		// 	title: MetaData.title,
		//     markers: MetaData.markers,
		//     Genre: MetaData.genreList,
		//     Actors: MetaData.actorList
		// 	        }


		// MetaData.people['VideoLen'] = MetaData.Videolength;
		// MetaData.people['Markers'] = MetaData.markers;
			console.log(MetaData.people )
		MetaData.sendToServer();

	}

	unsafeWindow.realitykings = realitykings;
	unsafeWindow.getVideoInfo = getVideoInfo
})();
