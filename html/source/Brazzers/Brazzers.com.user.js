// ==UserScript==
// @name        Brazzers.com
// @match      https://site-ma.brazzers.com/scene/*
// @grant        GM_xmlhttpRequest
// @grant        nsafeWindow
// @license     MIT
// @namespace https://greasyfork.org/users/984905
// @require http://media.lan/scripts/source/ScriptReq/VideoMetadata.js?112076
// @require http://media.lan/scripts/source/ScriptReq/Additional.js?644385
// @version     1.6.4
// @author      Bjorn
// @description 5/14/2026, 8:26:35 AM
// ==/UserScript==

class brazzers extends VideoMetaData
{
	// setup()
	// this.videoPlaylist = document.querySelector('.title-zone')
	// }
	basename(filePath, ext)
	{
		if (typeof filePath !== 'string')
		{
			throw new TypeError('filePath must be a string');
		}

		// Extract last part after slash
		let base = filePath.split(/[\\/]/).pop();

		// Remove extension if provided
		if (ext && base.endsWith(ext))
		{
			base = base.slice(0, -ext.length);
		}

		return base;
	}

	getFormatedVideoTitle(str)
	{
		var videoTitle = str.toLowerCase();
		videoTitle = videoTitle.replaceAll('-', '');
		return this.getBefore(videoTitle, '_');
	}

	getSearchTitle(str)
	{
		var titletxt = str.replaceAll(' ', '-').toLowerCase();
		titletxt = titletxt.replaceAll("'", '-');
		titletxt = titletxt.replaceAll(":", '-');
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
				this.video_file = urlstr[urlstr.length - 1] + '_1080p.mp4';
				this.addMetatag("video_file", this.video_file)
				return true;
			}
		});
	}

	getVideoGenreList()
	{
		var divList = document.querySelectorAll('div>h2');
		divList.forEach((divEl, idx) =>
		{
			if (divEl.innerText == 'INFORMATION')
			{
				var next = divList[idx].parentNode.parentNode.childNodes;
				var children = next[1].childNodes[1].childNodes;
				children.forEach((cEl) =>
				{
					this.genreList.push(cEl.innerHTML);
				});
				this.addMetatag("Genre", this.genreList)

				return true;
			}
		});
	}

	getVideoTitle()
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
				this.addMetatag("VideoName", this.title)
				return true;
			}
		});
	}
	getActionTags()
	{
		var t = document.querySelectorAll(".sc-2t5ssm-2")
		t.forEach((el) =>
		{
			var titleEl = el.querySelectorAll(".sc-2t5ssm-4")
			// console.log(titleEl[0])
			var tagTitle = titleEl[0].innerText
			var timeNodes = el.querySelectorAll(".sc-2t5ssm-7")
			timeNodes.forEach((tNode) =>
			{
				var timeCode = tNode.innerText;
				this.markers.push({
					Marker: tagTitle,
					timeCode: this.timeToSeconds(timeCode)
				})
				// this.markers.push({[this.timeToSeconds(timeCode)]: tagTitle})
			});
		})

		this.addMetatag("Markers", this.markers)

	}



	getVideoActors()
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
			// console.log(videoTitle + ' = ' + titletxt);
			if (videoTitle == titletxt)
			{
				var parentElement = hel.parentNode;
				var aList = parentElement.querySelectorAll('a');
				aList.forEach((m) =>
				{
					this.actorList.push(m.title);
				});
				this.addMetatag("Actors", this.actorList)
				return true;
			}
		});
	}

	getVideoLen()
	{
		this.VideoLen = '';
		var displayLenEl = document.querySelector(".vjs-duration-display")
		var videoLen = this.timeToSeconds(displayLenEl.innerText)
		this.addMetatag("VideoLen", videoLen)
	}
}

(function ()
{

	waitForElement('#lightboxOverlay', (el) =>
	{
		c = document.getElementById("popupCloseButton")
		c.click()
	});

	waitForElement('div > a.active', (el) =>
	{
		var markerBtn = el.cloneNode(true);
		markerBtn.classList.remove('active');
		markerBtn.innerHTML = 'Get Data';
		markerBtn.removeAttribute('href');
		markerBtn.onclick = getVideoInfo;
		el.parentNode.appendChild(markerBtn);
	});

	waitForElement('div > a.active', (el) =>
	{
		var markerBtn = el.cloneNode(true);
		markerBtn.classList.remove('active');
		markerBtn.innerHTML = 'Get Video Filename';
		markerBtn.removeAttribute('href');
		markerBtn.onclick = getVideoFilename;
		el.parentNode.appendChild(markerBtn);
	});

	function getVideoFilename()
	{
		vf = new brazzers();
		vf.getVideoFile()
		video_file = vf.basename(vf.video_file, '.mp4')
		vf = null
		showToast(video_file, 5000)

	}
	function getVideoInfo()
	{
		MetaData = new brazzers();
		MetaData.getActionTags();
		MetaData.getVideoLen()
		MetaData.getVideoDetails()
		// console.log(MetaData.getJsonData(MetaData.Metatags))
		//
		MetaData.sendToServer();

	}

	unsafeWindow.brazzers = brazzers;
})();
