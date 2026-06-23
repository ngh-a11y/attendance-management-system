x=int(input("enter integer"))
s=str(x)
n=len(s)
l1=[]
for ch in s:
    bv=(int(ch))*(10**(n-1))
    n-=1
    l1.append(bv)
l2=l1[::-1]  #reversed list of base values of the number. smallest to largest
ref={"M":1000,"D":500,"C":100,"L":50,"X":10,'V':5,"I":1}
roman = {1000: "M",500: "D",100: "C",50: "L",10: "X",5: "V",1: "I"}
values=list(ref.values())
keys=list(ref.keys())
rom=""
for nos in l1: #picking one base value no.
    if (str(nos))[0]=='4' or (str(nos))[0]=='9' :
        newlist=[]
        for ch in values:
            newlist.append(abs(ch-nos))
        rom+=roman[min(newlist)]
        rom += keys[newlist.index(min(newlist))]
        print(rom)
    else:
        newlist2=[]
        for ch in values:
            if ch-nos<0:
                break
            newlist2.append(ch-nos)
        rom += keys[newlist2.index(min(newlist2))]
        rom+=roman[min(newlist2)]
        print(rom)
        





                
