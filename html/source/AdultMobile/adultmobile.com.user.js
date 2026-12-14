// ==UserScript==
// @name        adultmobile.com
// @namespace   Violentmonkey Scripts
// @icon        https://images-assets-ht.project1content.com/AdultMobile/Common/Favicon/V1/64516c5a207b90.91395218.png
// @version     1.0.5
//
// @match       https://*.adultmobile.com/list/*
// @match       https://site-ma.adultmobile.com/scene/*
// @grant        GM_xmlhttpRequest
// @grant        nsafeWindow
//
// @require http://media.lan/scripts/source/ScriptReq/VideoMetadata.js?737166
// @require http://media.lan/scripts/source/ScriptReq/Additional.js?277688
//
// @author      bjorn
// @description adult mobile script
// ==/UserScript==

class adultmobile extends VideoMetaData
{
	setup()
	{
		// this.videoPlaylist = document.querySelector('.title-zone')
	}

	_getFormatedVideoTitle(str)
	{
		var videoTitle = str.toLowerCase();
		videoTitle = videoTitle.replaceAll('-', '');
		return this.getBefore(videoTitle, '_');
	}

	_getSearchTitle(str)
	{
		var titletxt = str.replaceAll(' ', '-').toLowerCase();
		titletxt = titletxt.replaceAll("'", '-');
		titletxt = titletxt.replaceAll('-', '');
		return titletxt;
	}

	getVideoFile()
	{
		var downloadList = document.querySelectorAll('head > meta');
		downloadList.forEach((el) =>
		{
			if (el.name == 'dti.url')
			{
				var urlstr = el.content.split('/');
				this.video_file = urlstr[urlstr.length - 1];
				return true;
			}
		});
	}

	getVideoGenreList()
	{
		var list = document.querySelector("div.sc-vdkjux-1.gznhzy")
		var divList = list.childNodes
		divList.forEach(el =>
		{
			this.genreList.push(el.innerHTML);
		});
	}

	_getVideoTitle()
	{
		if (this.video_file == '')
		{
			this.getVideoFile();
		}

		var videoTitle = this.getFormatedVideoTitle(this.video_file);

		var hElement = document.querySelectorAll('h2');

		hElement.forEach((hel) =>
		{
			var titletxt = this.getSearchTitle(hel.innerHTML);
			if (videoTitle == titletxt)
			{
				this.title = hel.innerHTML;
				return true;
			}
		});
	}

	getVideoActors()
	{

		var hElement = document.querySelectorAll(".sc-1b6bgon-8.iQQUXz");

		hElement.forEach(e =>
		{
			this.actorList.push(e.innerHTML);
		});
	}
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
		MetaData = new adultmobile();
		// MetaData.getVideoDetails()

		// console.log(MetaData)
		MetaData.sendToServer();

	}

	unsafeWindow.adultmobile = adultmobile;
})();




