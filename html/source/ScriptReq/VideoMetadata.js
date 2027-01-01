// ==UserScript==
// @name        Bsodergren Meta Library
// @version     1.5.8
// @grant       GM_xmlhttpRequest
// @grant       nsafeWindow
// @grant        GM_addStyle
// @author      Bjorn
// @run-at       document-end
// @license     MIT
// @namespace   https://greasyfork.org/users/984905
// ==/UserScript==

class VideoMetaData {
  constructor () {
    this.Metatags = {}
    this.markers = []
    this.genreList = []
    this.actorList = []
    this.studioName = ''
    this.title = ''
    this.VideoLen = ''
    this.video_file = ''
    this.Metamap = new Map()
  }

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
    titletxt = titletxt.replaceAll('?', '');
    titletxt = titletxt.replaceAll('!', '');
    titletxt = titletxt.replaceAll('...', '');


		return titletxt;
	}
  timeToSeconds (timeString) {
    if (timeString.split(':').length == 1) {
      timeString = '0:' + timeString
    }
    if (timeString.split(':').length == 2) {
      timeString = '0:' + timeString
    }
    const [hours, minutes, seconds] = timeString.split(':').map(Number)
    return hours * 3600 + minutes * 60 + seconds
  }

  addMetatag (keyName, Value) {
    this.Metamap.set(keyName, Value)
  }

  getVideoTitle () {}
  getVideoActors () {}
  getVideoFile () {}
  getVideoGenreList () {}
  getActionTags () {}

  getVideoDetails () {
    this.getVideoActors()
    this.getVideoFile()
    this.getVideoTitle()
    this.getVideoGenreList()
    // this.getActionTags()

    this.Metamap.forEach((obj, key) => {
      this.Metatags[key] = obj
    })

    // this.people = {
    //     VideoName: this.title,
    //     Genre: this.genreList,
    //     Actors: this.actorList,
    //     video_file: this.video_file
    // }
  }

  getJsonData (data) {
    return JSON.stringify(data)
  }

  getBefore (str, delimiter) {
    if (
      typeof str !== 'string' ||
      typeof delimiter !== 'string' ||
      delimiter.length === 0
    ) {
      throw new Error(
        'Invalid input: both arguments must be non-empty strings.'
      )
    }

    const index = str.indexOf(delimiter)
    return index === -1 ? str : str.substring(0, index)
  }

  sendToServer () {
    if (this.Metamap.size == 0) {
      this.getVideoDetails()
    }

    var hostname = window.location.host
    var pcs = hostname.split('.')
    var sitename = pcs[pcs.length - 2]

    var data = {
      action: 'saveJson',
      class: 'WebHelper',
      site: sitename,
      text: this.getJsonData(this.Metatags)
    }
    saveToLocalServer('process.php', data, 'Saved Markers')
  }
}
