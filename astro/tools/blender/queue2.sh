cd /home/user/r3d
P=./v/bin/python; mkdir -p out/still
C="1904-solutions,1904solutions-desktop-poster-v2,1904solutions-phone-poster-v2 67bc,67bc-desktop-poster,67bc-phone-poster bimbo-mesele,bimbomesele-desktop-poster,bimbomesele-phone-poster peakstone-law,peakstonelaw-desktop-poster,peakstonelaw-phone-poster umi-hair-braids,umihairbraids-desktop-poster,umihairbraids-phone-poster ejs-hair-world,ejshairworld-desktop-poster,ejshairworld-phone-poster cedrus-mfb,cedrusmfb-desktop-poster,cedrusmfb-phone-poster kuupsy,kuupsy-desktop-poster-v2,kuupsy-phone-poster-v2 stanley-jegede-foundation,thestanleyjegedefoundation-desktop-poster,thestanleyjegedefoundation-phone-poster amor-hotels,theamorhotels-desktop-poster,theamorhotels-phone-poster"
$P s1.py layers 900 48 out/still/g1 > st.log 2>&1
$P s2g.py 1400x900 24 out/still/g2w $C >> st.log 2>&1
$P s2.py still 1600x1000 28 out/still/g2 arch,stairs,helix,wheel,bowl,wide >> st.log 2>&1
$P s3.py still 1600x900 30 out/still/g3 hall,left,right,low,light >> st.log 2>&1
for c in $C; do IFS=, read n d p <<< "$c"; TOP=$d BOT=$d $P s1.py case 900 32 out/still/g1c_$n >> st.log 2>&1; PHONE=$p $P s3.py 0 1280x720 24 out/still/g3c_$n >> st.log 2>&1; done
echo done > queue2.done
