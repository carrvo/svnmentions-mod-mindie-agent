
version = $(error version is not set)

.DEFAULT_GOAL:= debian-package
.PHONY: clean

clean:
	sudo rm -Rf package

debian-package-dependencies:
	sudo apt install build-essential fakeroot devscripts dupload

debian-package-version:
	dch -v $(version)

debian-package:
	debuild -us -uc -Zxz
	mkdir package || true
	mv ../svnmentions-mod-mindie-agent_* package/
	mv ../svnmentions-hook-mod-mindie-agent_* package/

debsign:
	cd package && debsign svnmentions-mod-mindie-agent_$(version)_amd64.changes
	cd package && debsign svnmentions-hook-mod-mindie-agent_$(version)_amd64.changes

dupload:
	cd package && dupload --to debian-mentors
