# copy.sh

sqldir=$1

cp "$sqldir/DMN.sqlite" .
cp "$sqldir/DMN.sqlite-shm" .
cp "$sqldir/DMN.sqlite-wal" .
