import cv2
import numpy as np

video_path = 'road.mp4'
cap = cv2.VideoCapture(video_path)

if not cap.isOpened():
    exit()

ret, img = cap.read()
cv2.namedWindow('Select Window')
cv2.imshow('Select Window', img)


rect = cv2.selectROI('Select Window', img, fromCenter=False,showCrosshair=True)
cv2.destroyWindow('Select Window')



while True:

    ret, img = cap.read()
    if not ret:
        exit()

    cv2.imshow('img',img)

