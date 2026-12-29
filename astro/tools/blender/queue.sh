cd /home/user/r3d
P=./v/bin/python
$P s1.py seq 1000 24 out/q1 60 0 60 > q1.log 2>&1
$P s3.py 0 1920x1080 48 out/hero3 > h.log 2>&1
$P s2.py 0 1920x1080 48 out/hero2 >> h.log 2>&1
$P s1.py 0 1500 64 out/hero1 >> h.log 2>&1
$P s3.py seq 1280x720 18 out/q3 56 0 56 > q3.log 2>&1
$P s2.py seq 1280x720 18 out/q2 60 0 60 > q2.log 2>&1
$P s3.py seq 640x960 16 out/q3p 40 0 40 > q3p.log 2>&1
$P s2.py seq 640x960 16 out/q2p 40 0 40 > q2p.log 2>&1
bash queue2.sh
echo done > queue.done
